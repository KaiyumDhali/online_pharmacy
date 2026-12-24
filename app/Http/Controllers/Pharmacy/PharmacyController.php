<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Services\BatchAllocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

/**
 * Pharmacy specific screens: expiry / batch stock, low stock, prescription register.
 * Every list is server-side (DataTables) and built from aggregated sub-queries,
 * so it stays fast with 40,000+ products.
 */
class PharmacyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read stock report')->except(['productBatches', 'pack']);
    }

    /** Batch-wise remaining stock (only batches that still have quantity and an expiry date). */
    private function batchQuery()
    {
        return DB::table('stocks')
            ->selectRaw('product_id, batch_no, expiry_date, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS remaining')
            ->whereNotNull('expiry_date')
            ->whereRaw("CAST(expiry_date AS CHAR) <> ''")
            ->groupBy('product_id', 'batch_no', 'expiry_date')
            ->havingRaw('remaining > 0');
    }

    /** Total stock per product. */
    private function stockSummaryQuery()
    {
        return DB::table('stocks')
            ->selectRaw('product_id, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS qty')
            ->groupBy('product_id');
    }

    // ------------------------------------------------------------------ dashboard
    public function dashboard()
    {
        $counts = \App\Services\PharmacyStats::counts();

        return view('pages.pharmacy.dashboard', compact('counts'));
    }

    // ------------------------------------------------------------------ day closing
    public function dayClosing(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));

        $accounts = DB::table('finance_transactions as t')
            ->join('finance_accounts as a', 'a.id', '=', 't.acid')
            ->join('finance_groups as g', 'g.group_code', '=', 'a.account_group_code')
            ->whereIn('g.group_name', ['Cash in hand', 'Mobile Bank', 'Bank Account'])
            ->whereDate('t.voucher_date', $date)
            ->groupBy('a.id', 'a.account_name')
            ->selectRaw("a.account_name, SUM(IF(t.balance_type = 'Dr', t.amount, 0)) AS money_in,
                         SUM(IF(t.balance_type = 'Cr', t.amount, 0)) AS money_out")
            ->get();

        $total = fn ($type, $side) => DB::table('finance_transactions')->whereDate('voucher_date', $date)
            ->where('type', $type)->where('balance_type', $side)->whereNull('payment_type')->sum('amount');
        $sales = $total('SV', 'Dr');
        $returns = $total('SR', 'Cr');

        return view('pages.pharmacy.day_closing', compact('date', 'accounts', 'sales', 'returns'));
    }

    // ------------------------------------------------------------------ expiry
    public function expiry()
    {
        return view('pages.pharmacy.expiry');
    }

    public function expiryData(Request $request)
    {
        $range = $request->input('range', '90');       // expired | 30 | 60 | 90 | 180 | all
        $today = date('Y-m-d');

        $query = DB::query()
            ->fromSub($this->batchQuery(), 'b')
            ->join('products', 'products.id', '=', 'b.product_id')
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->selectRaw('products.id AS product_id, products.product_name, products.generic_name, products.product_code,
                         products.manufacturer, products.rack_location, product_units.unit_name,
                         b.batch_no, b.expiry_date, b.remaining,
                         DATEDIFF(b.expiry_date, CURDATE()) AS days_left,
                         (b.remaining * products.purchase_price) AS stock_value');

        if ($range === 'expired') {
            $query->where('b.expiry_date', '<', $today);
        } elseif (ctype_digit((string) $range)) {
            $query->whereBetween('b.expiry_date', [$today, date('Y-m-d', strtotime("+{$range} days"))]);
        }

        return DataTables::query($query)
            ->filter(function ($q) use ($request) {
                $term = trim((string) data_get($request->input('search'), 'value', ''));
                if ($term !== '') {
                    $q->where(function ($w) use ($term) {
                        $w->where('products.product_name', 'like', '%' . $term . '%')
                            ->orWhere('products.generic_name', 'like', '%' . $term . '%')
                            ->orWhere('products.product_code', 'like', $term . '%')
                            ->orWhere('b.batch_no', 'like', $term . '%');
                    });
                }
            })
            ->editColumn('days_left', function ($r) {
                if ($r->days_left === null) {
                    return '-';
                }
                $cls = $r->days_left < 0 ? 'danger' : ($r->days_left <= 30 ? 'warning' : 'info');
                $txt = $r->days_left < 0 ? 'Expired ' . abs($r->days_left) . 'd ago' : $r->days_left . ' days';
                return '<span class="badge badge-light-' . $cls . '">' . $txt . '</span>';
            })
            ->editColumn('remaining', fn ($r) => number_format($r->remaining, 2))
            ->editColumn('stock_value', fn ($r) => number_format($r->stock_value, 2))
            ->rawColumns(['days_left'])
            ->toJson();
    }

    // GET lists shelves for a product; POST assigns one (optionally creating rack + shelf first).
    public function rackShelf(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'shelf_id' => 'nullable|integer|exists:shelfs,id',
            'rack_name' => 'nullable|required_with:shelf_name|string|max:100',
            'shelf_name' => 'nullable|required_with:rack_name|string|max:100',
        ]);
        $product = \App\Models\Product::findOrFail($data['product_id']);

        if ($request->isMethod('post')) {
            $shelfId = $data['shelf_id'] ?? null;
            if (!empty($data['rack_name'])) {
                $rack = \App\Models\Rack::firstOrCreate(['name' => trim($data['rack_name'])], ['status' => 1]);
                $shelfId = \App\Models\Shelf::firstOrCreate(['rack_id' => $rack->id, 'name' => trim($data['shelf_name'])], ['status' => 1])->id;
            }
            $product->shelf_id = $shelfId;
            if (!$shelfId) {
                $product->rack_id = null;
                $product->rack_location = null;
            }
            $product->save();
        }

        return response()->json([
            'selected' => $product->shelf_id,
            'shelves' => \App\Models\Shelf::with('rack')->where('status', 1)->get()
                ->map(fn ($s) => ['id' => $s->id, 'label' => $s->rack?->name . ' / ' . $s->name]),
        ]);
    }

    public function location(Request $request)
    {
        return response()->json([
            'location' => DB::table('products')->where('id', (int) $request->query('id'))->value('rack_location'),
        ]);
    }

    public function expiredOut(Request $request)
    {
        return $this->removeBatch($request, false);
    }

    public function expiryReplace(Request $request)
    {
        return $this->removeBatch($request, true);
    }

    // Takes stock out of one batch; for a supplier replacement the new batch is stocked in too.
    private function removeBatch(Request $request, bool $replace)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'batch_no' => 'nullable|string',
            'expiry_date' => 'required|date',
            'qty' => 'required|numeric|gt:0',
            'new_batch' => ($replace ? 'required' : 'nullable') . '|string',
            'new_expiry' => ($replace ? 'required' : 'nullable') . '|date|after:today',
            'remarks' => 'nullable|string|max:190',
        ]);

        DB::transaction(function () use ($data, $replace) {
            $rows = DB::table('stocks')->where('product_id', $data['product_id'])
                ->where('expiry_date', $data['expiry_date'])
                ->where(fn ($q) => ($data['batch_no'] ?? null) === null
                    ? $q->whereNull('batch_no')->orWhere('batch_no', '')
                    : $q->where('batch_no', $data['batch_no']))
                ->lockForUpdate()->get();

            $left = (float) $data['qty'];
            $price = (float) DB::table('products')->where('id', $data['product_id'])->value('purchase_price');
            $base = [
                'product_id' => $data['product_id'], 'stock_date' => date('Y-m-d'), 'purchase_price' => $price,
                'status' => 1, 'done_by' => auth()->user()->name, 'created_at' => now(), 'updated_at' => now(),
            ];

            foreach ($rows->groupBy('warehouse_id') as $warehouseId => $group) {
                $qty = min($left, $group->sum('stock_in_quantity') - $group->sum('stock_out_quantity'));
                if ($qty <= 0) continue;
                $left -= $qty;

                DB::table('stocks')->insert($base + [
                    'warehouse_id' => $warehouseId ?: null,
                    'stock_type' => $replace ? 'expiry_replace_out' : 'expired_out',
                    'batch_no' => $data['batch_no'] ?? null, 'expiry_date' => $data['expiry_date'],
                    'stock_in_quantity' => 0, 'stock_out_quantity' => $qty,
                    'stock_out_unit_price' => $price, 'stock_out_total_amount' => $qty * $price,
                    'remarks' => $data['remarks'] ?? ($replace ? 'Supplier replace' : 'Expired'),
                ]);
                if ($replace) {
                    DB::table('stocks')->insert($base + [
                        'warehouse_id' => $warehouseId ?: null, 'stock_type' => 'expiry_replace_in',
                        'batch_no' => $data['new_batch'], 'expiry_date' => $data['new_expiry'],
                        'stock_in_quantity' => $qty, 'stock_out_quantity' => 0,
                        'stock_in_unit_price' => $price, 'stock_in_total_amount' => $qty * $price,
                        'remarks' => $data['remarks'] ?? 'Supplier replace',
                    ]);
                }
            }

            // accounts entry: Dr Expired Stock Loss, Cr Purchase (a supplier replacement is not a loss)
            $loss = DB::table('finance_accounts')->where('account_name', 'Expired Stock Loss')->first();
            $amount = round(((float) $data['qty'] - $left) * $price, 2);
            if (!$replace && $loss && $amount > 0) {
                $no = DB::table('invoiceno')->lockForUpdate()->first()->voucher_no;
                DB::table('invoiceno')->update(['voucher_no' => $no + 1]);
                $purchaseId = $GLOBALS['PurchaseAccountID'];
                $purchaseName = DB::table('finance_accounts')->where('id', $purchaseId)->value('account_name');
                foreach ([[$loss->id, $purchaseName, 'Dr'], [$purchaseId, $loss->account_name, 'Cr']] as [$acid, $to, $side]) {
                    DB::table('finance_transactions')->insert([
                        'company_code' => '01', 'voucher_no' => '01JV' . str_pad($no, 6, '0', STR_PAD_LEFT),
                        'voucher_date' => date('Y-m-d'), 'transaction_date' => date('Y-m-d'), 'type' => 'JV',
                        'acid' => $acid, 'to_acc_name' => $to, 'balance_type' => $side, 'amount' => $amount,
                        'narration' => 'Expired stock, product ID ' . $data['product_id'],
                        'done_by' => auth()->user()->name, 'transaction_by' => auth()->user()->name,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }

            if ($left > 0.0001) {
                throw \Illuminate\Validation\ValidationException::withMessages(['qty' => 'Quantity is more than the stock of this batch.']);
            }
        });

        return back()->with('success', $replace ? 'Batch replaced.' : 'Expired stock removed.');
    }

    public function expiryHistory()
    {
        $rows = DB::table('stocks as s')->join('products as p', 'p.id', '=', 's.product_id')
            ->whereIn('s.stock_type', ['expired_out', 'expiry_replace_out', 'expiry_replace_in'])
            ->select('s.*', 'p.product_name')->orderByDesc('s.id')->paginate(50);

        return view('pages.pharmacy.expiry_history', compact('rows'));
    }

    // ------------------------------------------------------------------ low stock
    private function lowStockQuery()
    {
        return DB::table('products')
            ->leftJoinSub($this->stockSummaryQuery(), 's', 's.product_id', '=', 'products.id')
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->where('products.status', 1)
            ->where('products.minimum_alert_quantity', '>', 0)
            ->whereRaw('COALESCE(s.qty, 0) <= products.minimum_alert_quantity')
            ->selectRaw('products.id, products.product_name, products.generic_name, products.product_code,
                         products.manufacturer, product_units.unit_name, products.minimum_alert_quantity,
                         COALESCE(s.qty, 0) AS qty,
                         GREATEST(products.minimum_alert_quantity * 2 - COALESCE(s.qty, 0), 0) AS suggested_order_qty');
    }

    public function lowStock()
    {
        return view('pages.pharmacy.low_stock');
    }

    public function lowStockData(Request $request)
    {
        return DataTables::query($this->lowStockQuery())
            ->filter(function ($q) use ($request) {
                $term = trim((string) data_get($request->input('search'), 'value', ''));
                if ($term !== '') {
                    $q->where(function ($w) use ($term) {
                        $w->where('products.product_name', 'like', '%' . $term . '%')
                            ->orWhere('products.generic_name', 'like', '%' . $term . '%')
                            ->orWhere('products.product_code', 'like', $term . '%');
                    });
                }
            })
            ->editColumn('qty', fn ($r) => number_format($r->qty, 2))
            ->editColumn('suggested_order_qty', fn ($r) => number_format($r->suggested_order_qty, 2))
            ->toJson();
    }

    // ------------------------------------------------------------------ prescription register
    public function prescriptions()
    {
        return view('pages.pharmacy.prescriptions');
    }

    public function prescriptionsData(Request $request)
    {
        $query = DB::table('prescriptions')->select('prescriptions.*');

        if ($request->input('controlled') === '1') {
            $query->where('has_controlled_drug', 1);
        }
        if ($request->filled('from')) {
            $query->whereDate('prescription_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('prescription_date', '<=', $request->to);
        }

        return DataTables::query($query)
            ->filter(function ($q) use ($request) {
                $term = trim((string) data_get($request->input('search'), 'value', ''));
                if ($term !== '') {
                    $q->where(function ($w) use ($term) {
                        $w->where('invoice_no', 'like', $term . '%')
                            ->orWhere('patient_name', 'like', '%' . $term . '%')
                            ->orWhere('doctor_name', 'like', '%' . $term . '%')
                            ->orWhere('doctor_reg_no', 'like', $term . '%');
                    });
                }
            })
            ->editColumn('has_controlled_drug', fn ($r) => $r->has_controlled_drug
                ? '<span class="badge badge-light-danger">Controlled</span>' : '<span class="badge badge-light-warning">Rx</span>')
            ->editColumn('invoice_no', fn ($r) => empty($r->image_path) ? e($r->invoice_no)
                : '<a target="_blank" href="' . route('pharmacy.prescription_image', $r->id) . '">' . e($r->invoice_no) . ' (photo)</a>')
            ->rawColumns(['has_controlled_drug', 'invoice_no'])
            ->toJson();
    }

    public function prescriptionImage($id)
    {
        $path = DB::table('prescriptions')->where('id', (int) $id)->value('image_path');
        abort_unless($path && \Illuminate\Support\Facades\Storage::disk('local')->exists($path), 404);

        return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path($path));
    }

    /** Low stock list as a CSV purchase order. */
    public function lowStockExport()
    {
        $rows = $this->lowStockQuery()->orderBy('products.manufacturer')->orderBy('products.product_name')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Company', 'Product', 'Generic', 'Unit', 'In stock', 'Order qty']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->manufacturer, $r->product_name, $r->generic_name, $r->unit_name, $r->qty, $r->suggested_order_qty]);
            }
            fclose($out);
        }, 'purchase-order-' . date('Y-m-d') . '.csv');
    }

    // ------------------------------------------------------------------ pack sizes (stock is kept in pieces)
    public function packs()
    {
        $rows = DB::table('product_packs as k')->join('products as p', 'p.id', '=', 'k.product_id')
            ->select('k.*', 'p.product_name')->orderBy('p.product_name')->paginate(50);

        return view('pages.pharmacy.packs', compact('rows'));
    }

    public function savePack(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'mrp' => 'nullable|numeric|min:0',
            'pieces_per_strip' => 'required|integer|min:1',
            'strips_per_box' => 'required|integer|min:1',
        ]);
        DB::table('product_packs')->updateOrInsert(['product_id' => $data['product_id']], $data);

        return back()->with('success', 'Pack size saved.');
    }

    public function pack($id)
    {
        $pack = \Illuminate\Support\Facades\Schema::hasTable('product_packs')
            ? DB::table('product_packs')->where('product_id', (int) $id)->first() : null;

        return response()->json($pack);
    }

    // ------------------------------------------------------------------ invoice edit history
    public function invoiceHistory()
    {
        $rows = DB::table('invoice_histories')->orderByDesc('id')->paginate(30);

        return view('pages.pharmacy.invoice_history', compact('rows'));
    }

    // ------------------------------------------------------------------ POS helper
    /** Batches that will be used (FEFO order) for a product – shown next to the product in POS. */
    public function productBatches($productId)
    {
        return response()->json(
            BatchAllocator::batches((int) $productId, null, false)->map(fn ($b) => [
                'batch_no' => $b->batch_no,
                'expiry_date' => $b->expiry_date,
                'remaining' => (float) $b->remaining,
            ])->values()
        );
    }
}
