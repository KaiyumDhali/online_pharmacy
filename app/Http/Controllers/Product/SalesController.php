<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Services\InvoiceTotals;
use App\Models\CustomerType;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use App\Models\Prescription;
use App\Services\BatchAllocator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Validator;
use Carbon\Carbon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ProductService;
use App\Models\ProductServiceDetail;

use Illuminate\Support\Facades\View;
use App\Models\FinanceAccount;
use App\Models\FinanceTransaction;

use NumberFormatter;
use Rmunate\Utilities\SpellNumber;
use Illuminate\Support\Facades\Storage;

use Illuminate\Pagination\LengthAwarePaginator;

class SalesController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read sales|write sales|create sales', ['only' => ['index', 'show']]);
        $this->middleware('permission:create sales', ['only' => ['create', 'store']]);
        $this->middleware('permission:write sales', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:read sales report', ['only' => ['sales_report', 'salesDateSearch', 'salesSearch']]);
        $this->middleware('permission:read item wise profit', ['only' => ['salesProfitItemWise']]);
        $this->middleware('permission:read invoice wise profit', ['only' => ['salesProfitInvoiceWise']]);
    }

    // purchaseInvoiceReturn
    public function salesInvoiceReturn($invoiceNo)
    {
        $stocks = Stock::with(['product', 'unit'])->where('invoice_no', $invoiceNo)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        return view('pages.product.stock.sales_invoice_return', compact('invoiceNo', 'stocks', 'customerAccounts'));
    }

    public function salesInvoiceReturnStore(Request $request, $invoiceNo)
    {
        //  dd($request->all());
        $validator = Validator::make($request->all(), [
            'table_product_id' => 'required',
            'voucher_date' => 'required',
            'customer_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $salesDate = $request->input('voucher_date');
        $netTotalAmount = $request->input('netTotalAmount');
        $returnNetTotalAmount = $request->input('returnNetTotalAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
        // customer id and name
        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        // get invoice no
        $getSalesNumber = $invoiceNo;
        $salesNumber = str_replace('INV', 'RTS', $getSalesNumber);

        DB::beginTransaction();
        try {
            // get voucher_no (row lock stops two sales getting the same number)
            $voucher = DB::table('invoiceno')->lockForUpdate()->first();
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            $salesProductData = [];
            
            // foreach ($request->get('table_product_id') as $key => $productId) {
            //     $stockOut = new Stock();

            //     $stockQuantity = $request->input('table_product_quantity')[$key];
            //     $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
            //     $stockPrice = $request->input('table_product_price')[$key];
            //     $stockDiscount = $request->input('table_product_discount')[$key];
            //     $stockTotal = $request->input('table_product_cart_amount')[$key];
            //     $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];

            //     $product = Product::find($productId);
            //     $productName = $product ? $product->product_name : 'Unknown Product';

            //     if ($stockReturnQuantity > 0) {
            //         // $stockOut->warehouse_id = $request->input('warehouse_id');
            //         // $stockOut->delivery_challan_no = $deliveryChallanNumber;
            //         $stockOut->stock_date = $salesDate;
            //         $stockOut->stock_type = 'In';
            //         $stockOut->invoice_no = $salesNumber; // invoice no
            //         $stockOut->product_id = $productId;
            //         $stockOut->customer_id = $customerId;
            //         $stockOut->stock_out_quantity = 0;
            //         $stockOut->stock_in_quantity = $stockReturnQuantity;
            //         $stockOut->stock_in_unit_price = $stockPrice;
            //         $stockOut->stock_in_discount = $stockDiscount;
            //         $stockOut->stock_in_total_amount = $stockReturnTotal;
            //         $stockOut->done_by = $done_by;
            //         $stockOut->status = 1;
            //         $stockOut->remarks = $remarks;
            //         $stockOut->save();
            //         $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
            //     }
            // }


            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockOut = new Stock();
            
                $stockQuantity = $request->input('table_product_quantity')[$key]; // originally sold
                $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];
            
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';
            
                $invoiceSuffix = substr($invoiceNo, 3); // get '0005' from 'INV0005'
                //dd($invoiceSuffix);
                $alreadyReturned = Stock::where('product_id', $productId)
                    ->where('stock_type', 'In')
                    ->where(function ($query) use ($invoiceNo, $invoiceSuffix) {
                        $query->where('invoice_no', 'like', 'RTS' . $invoiceSuffix . '%')
                              ->orWhere('invoice_no', $invoiceNo); // fallback in case someone used INV directly
                    })
                    ->sum('stock_in_quantity');
                
                $soldQty = Stock::where('invoice_no', $invoiceNo)
                    ->where('product_id', $productId)
                    ->sum('stock_out_quantity');
                
                $maxReturnable = $soldQty - $alreadyReturned;
                
                if ($stockReturnQuantity > $maxReturnable) {
                    DB::rollBack();
                    return back()->withErrors([
                        'error' => "You’re trying to return $stockReturnQuantity for '$productName', 
                                    but only $maxReturnable is returnable (already returned: $alreadyReturned of $soldQty)."
                    ])->withInput();
                }
            
                if ($stockReturnQuantity > 0) {
                    $back = fn ($r) => Stock::where('product_id', $productId)->where('stock_type', 'In')
                        ->where('invoice_no', $salesNumber)->where('batch_no', $r->batch_no)
                        ->where('expiry_date', $r->expiry_date)->where('warehouse_id', $r->warehouse_id)->sum('stock_in_quantity');
                    $left = (float) $stockReturnQuantity;
                    $sold = Stock::where('invoice_no', $invoiceNo)->where('product_id', $productId)
                        ->selectRaw('batch_no, expiry_date, warehouse_id, MAX(purchase_price) AS purchase_price, SUM(stock_out_quantity) AS qty')
                        ->groupBy('batch_no', 'expiry_date', 'warehouse_id')->get();
                    foreach ($sold as $row) {
                        $take = min($left, $row->qty - $back($row));
                        if ($take <= 0) continue;
                        $left -= $take;
                        $in = new Stock();
                        $in->stock_date = $salesDate;
                        $in->stock_type = 'In';
                        $in->invoice_no = $salesNumber;
                        $in->product_id = $productId;
                        $in->customer_id = $customerId;
                        $in->batch_no = $row->batch_no;
                        $in->expiry_date = $row->expiry_date;
                        $in->warehouse_id = $row->warehouse_id;
                        $in->purchase_price = $row->purchase_price;
                        $in->stock_out_quantity = 0;
                        $in->stock_in_quantity = $take;
                        $in->stock_in_unit_price = $stockPrice;
                        $in->stock_in_total_amount = round($stockReturnTotal * $take / $stockReturnQuantity, 2);
                        $in->done_by = $done_by;
                        $in->status = 1;
                        $in->remarks = $remarks;
                        $in->save();
                    }

                    $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
                }
            }
            
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice No:' . $salesNumber . ', ' . $salesProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo, // $crVoucherNo
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add sales return history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales Return History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber
        ]);
    }

    public function salesInvoiceReturnList()
    {
        
        return view('pages.product.stock.sales_return_invoice_wise');
    }

    public function salesInvoiceReturnListSearch($startDate, $endDate, $pdf)
    {
        $inv = 'RTS';
        $query = Stock::selectRaw('stocks.invoice_no, stocks.customer_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_in_discount) as total_discount, SUM(stocks.stock_in_total_amount) as total_amount')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001'); // Account Payable code 100020001 use customer
            })
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'DESC')
                ->get();
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_return_report_pdf', array('dateWisePurchaseSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-purchase_date_invoice_wise_report_pdf.pdf');
        }
    }

    public function salesReturnInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        //  dd($stocks);
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->whereNull('payment_type')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();
        return view('pages.product.stock.sales_return_invoice_details', compact('stocks'));
    }

    public function purchaseReturnInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoices)->get();
        // dd($stocks);
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.sales_return_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-sales_return_invoice.pdf');
    }



    public function index()
    {

        // $product_code='FG 30';

        // $productDetails_2 = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
        // ->with('unit')
        // ->withSum('productStock', 'stock_in_quantity') 
        // ->withSum('productStock', 'stock_out_quantity')
        // ->where('product_code', $product_code)
        // ->first();

        // dd($productDetails_2);

        $warehouses = Warehouse::where('status', 1)->get();
        $products = []; // products are searched via AJAX (products.search); never load the whole catalogue
        $units = ProductUnit::get();
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.product.stock._stock-out', compact('products', 'warehouses', 'units', 'customers', 'customerAccounts', 'toAccounts', 'customerTypes'));
    }

    // customerDetails ----------------------------------------------
    public function customerDetails($id)
    {
        $summary = DB::table('finance_accounts AS fa')
            ->join(DB::raw('(
                SELECT
                    sl.to_acc_name,
                    SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS total_debits,
                    SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) AS total_credits,
                    SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) -
                    SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS net_balance
                FROM
                    finance_transactions AS sl
                GROUP BY
                    sl.to_acc_name
                ) AS balances'), 'fa.account_name', '=', 'balances.to_acc_name')
            ->where('fa.id', $id)
            ->select('fa.*', 'balances.total_debits', 'balances.total_credits', 'balances.net_balance')
            ->first();
        if ($summary) {
            return response()->json($summary);
        } else {
            return response()->json(['error' => 'Not Found'], 404);
        }
    }

    // Sales Store ----------------------------------------------
    public function store(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'voucher_date' => 'required',
            'customer_id' => 'required',
            'givenAmount' => 'required',
            'table_product_id' => 'required',
            'rx_image' => 'nullable|image|max:4096',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Prescription is mandatory when the cart holds a prescription-only / controlled drug
        $rxProducts = Product::whereIn('id', (array) $request->get('table_product_id'))
            ->where(function ($q) {
                $q->where('is_prescription_required', 1)->orWhere('is_controlled_drug', 1);
            })->get(['id', 'product_name', 'is_controlled_drug']);
        $hasRx = $rxProducts->isNotEmpty();
        $hasControlled = $rxProducts->contains(fn ($p) => $p->is_controlled_drug == 1);
        if ($hasRx && (!$request->filled('rx_doctor_name') || !$request->filled('rx_patient_name'))) {
            return back()->withErrors(['error' => 'Prescription required for: ' . $rxProducts->pluck('product_name')->implode(', ')
                . '. Please enter patient name and doctor name.'])->withInput();
        }
        if ($hasControlled && !$request->filled('rx_doctor_reg_no')) {
            return back()->withErrors(['error' => 'Doctor registration no. is required for controlled drugs.'])->withInput();
        }

        $salesDate = $request->input('voucher_date');
        $totals = InvoiceTotals::from($request);
        $netTotalAmount = $totals['net'];
        $givenAmount = $request->input('givenAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        $payAccountId = $request->input('receive_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        //$payment_type = $request->input('payment_type');
        $payment_type = $payAccGroupName;

        //payment info
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        DB::beginTransaction();
        try {
            // get voucher_no
            $voucher = DB::table('invoiceno')->lockForUpdate()->first('voucher_no');
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            // get sales_no
            $salesNo = DB::table('invoiceno')->lockForUpdate()->first('sales_no');
            $getSalesNo = $salesNo->sales_no;
            $salesNumber = 'INV' . str_pad($getSalesNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'sales_no' => $getSalesNo + 1,
            ]);

            // get delivery_challan_no
            $deliveryChallanNo = DB::table('invoiceno')->lockForUpdate()->first('delivery_challan_no');
            $getDeliveryChallanNo = $deliveryChallanNo->delivery_challan_no;
            $deliveryChallanNumber = 'CHA' . str_pad($getDeliveryChallanNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'delivery_challan_no' => $getDeliveryChallanNo + 1,
            ]);

            $salesProductData = [];
            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = (float) $request->input('table_product_discount')[$key];
                $stockTotal = (float) $request->input('table_product_cart_amount')[$key];
                $purchasePrice = $request->input('table_purchase_price')[$key];
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                // FEFO: sell from the earliest-expiring non-expired batch first; one stock row per batch
                $allocations = BatchAllocator::allocate((int) $productId, (float) $stockQuantity);
                $lastIndex = count($allocations) - 1;
                $remainingTotal = $stockTotal;
                $remainingDiscount = $stockDiscount;

                foreach ($allocations as $i => $alloc) {
                    $ratio = $stockQuantity > 0 ? $alloc['qty'] / $stockQuantity : 1;
                    $rowTotal = $i === $lastIndex ? $remainingTotal : round($stockTotal * $ratio, 2);
                    $rowDiscount = $i === $lastIndex ? $remainingDiscount : round($stockDiscount * $ratio, 2);
                    $remainingTotal = round($remainingTotal - $rowTotal, 2);
                    $remainingDiscount = round($remainingDiscount - $rowDiscount, 2);

                    $stockOut = new Stock();
                    $stockOut->warehouse_id = $alloc['warehouse_id'];
                    $stockOut->stock_date = $salesDate;
                    $stockOut->stock_type = 'Out';
                    $stockOut->delivery_challan_no = $deliveryChallanNumber;
                    $stockOut->invoice_no = $salesNumber;
                    $stockOut->customer_id = $customerId;
                    $stockOut->product_id = $productId;
                    $stockOut->purchase_price = $purchasePrice;
                    $stockOut->stock_in_quantity = 0;
                    $stockOut->stock_out_quantity = $alloc['qty'];
                    $stockOut->stock_out_unit_price = $stockPrice;
                    $stockOut->stock_out_discount = $rowDiscount;
                    $stockOut->stock_out_total_amount = $rowTotal;
                    $stockOut->batch_no = $alloc['batch_no'];
                    $stockOut->expiry_date = $alloc['expiry_date'];
                    $stockOut->inv_discount = $totals['inv_discount'];
                    $stockOut->vat_rate = $totals['vat_rate'];
                    $stockOut->vat_amount = $totals['vat_amount'];
                    $stockOut->status = 1;
                    $stockOut->remarks = $remarks;
                    $stockOut->done_by = $done_by;
                    $stockOut->save();
                }
                $salesProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal\n";
            }

            if ($hasRx) {
                $image = $request->hasFile('rx_image') && \Illuminate\Support\Facades\Schema::hasColumn('prescriptions', 'image_path')
                    ? ['image_path' => $request->file('rx_image')->store('prescriptions', 'local')] : [];
                Prescription::create($image + [
                    'invoice_no' => $salesNumber,
                    'customer_id' => $customerId,
                    'patient_name' => $request->input('rx_patient_name'),
                    'patient_age' => $request->input('rx_patient_age'),
                    'patient_phone' => $request->input('rx_patient_phone'),
                    'doctor_name' => $request->input('rx_doctor_name'),
                    'doctor_reg_no' => $request->input('rx_doctor_reg_no'),
                    'prescription_no' => $request->input('rx_prescription_no'),
                    'prescription_date' => $request->input('rx_prescription_date') ?: $salesDate,
                    'has_controlled_drug' => $hasControlled,
                    'notes' => $request->input('rx_notes'),
                    'done_by' => $done_by,
                ]);
            }
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice:' . $salesNumber . ', ' . $salesProductData_string;
            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            if ($givenAmount > 0) {
                $formatAmount = formatCurrency($givenAmount);

                if ($payAccGroupName == 'Bank Account') {
                    if ($cheque_type == 'Cheque') {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
                    } else {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
                    }
                } else if ($payAccGroupName == 'Mobile Bank') {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
                } else {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK $remarks\n";
                }

                $narration = implode("\n", $narration);
                echo $narration;

                $financeTransaction3 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $customerId,
                    'to_acc_name' => $payAccName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                $financeTransaction4 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $payAccountId,
                    'to_acc_name' => $customerName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
            DB::commit();
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            throw $e;
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber,
            'delivery_challan' => $deliveryChallanNumber,
        ]);
    }

    // Sales Challan Report ----------------------------------------------
    public function salesChallanReport(Request $request)
    {
        return view('pages.product.stock.sales_report_challan_wise');
    }
    public function salesChallanDateSearch($startDate, $endDate, $pdf)
    {
        $query = Stock::selectRaw('stocks.delivery_challan_no, stocks.invoice_no, stocks.customer_id, fa.account_name, fa.account_address, fa.account_mobile, MIN(stocks.stock_date) as stock_date')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001');
            });
        if ($startDate && $endDate) {
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }
        $salesInvoices = $query->groupBy('stocks.delivery_challan_no', 'stocks.invoice_no', 'stocks.customer_id', 'fa.account_name', 'fa.account_address', 'fa.account_mobile')
            ->orderBy('stocks.id', 'DESC')
            ->get();

        if ($pdf == "list") {
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_challan_wise_report_pdf', array('dateWiseSalesSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }
    public function salesChallanDetails($challanNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();
        // $customer_ids = $stocks->pluck('customer_id')->unique();
        // $acid = $customer_ids->first();
        return view('pages.product.stock.sales_report_challan_details', compact('stocks'));
    }
    public function salesChallanDetailsPdf($challanNo)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

    }
    public function salesGatepassDetailsPdf($challanNo)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_gatepass_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

    }

    // Sales Invoice Report ----------------------------------------------
    public function salesInvoiceReport(Request $request)
    {
        return view('pages.product.stock.sales_report_invoice_wise');
    }

    // $startDate, $endDate, $pdf
    public function salesInvoiceDateSearch($startDate, $endDate, $pdf)
    {
        $inv = 'INV';
        $query = Stock::selectRaw('stocks.invoice_no, stocks.customer_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_out_discount) as total_discount, SUM(stocks.stock_out_total_amount) as total_amount')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001');  // Account Payable code 100020001 use Customer
            })
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');
        // if ($startDate != 0 && $endDate != 0) {
        //     $query->whereBetween('stocks.stock_date', [$startDate, $endDate]);
        // }
        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_report_pdf', array('dateWiseSalesSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-sales_date_invoice_wise_report_pdf.pdf');
        }
    }
    public function salesInvoiceEdit($invoiceNo)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = []; // products are searched via AJAX (products.search); never load the whole catalogue
        $units = ProductUnit::get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();

        $stocks = Stock::with(['product', 'unit', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customerFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->select('voucher_no', 'delivery_challan_no', 'voucher_date')->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->where('balance_type', 'Cr')->select('amount', 'to_acc_name')->first();

        return view('pages.product.stock.sales_invoice_edit', compact('warehouses', 'invoiceNo', 'products', 'units', 'customerAccounts', 'toAccounts', 'customerTypes', 'stocks', 'customerPayment', 'customerFinance'));
    }
    public function salesInvoiceUpdate(Request $request, $invoiceNo)
    {
        // dd($invoiceNo);
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'voucher_date' => 'required',
            'customer_id' => 'required',
            'givenAmount' => 'required',
            'table_product_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // get sales_no
        $salesNumber = $invoiceNo;
        // get voucher_no
        $voucherNo = $request->input('voucher_no');
        // get created_at
        $createdAt = $request->input('created_at');
        // get delivery_challan_no
        $deliveryChallanNumber = $request->input('delivery_challan_no');

        $salesDate = $request->input('voucher_date');
        $totals = InvoiceTotals::from($request);
        $netTotalAmount = $totals['net'];
        $givenAmount = $request->input('givenAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        $payAccountId = $request->input('receive_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');
        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        $payment_type = $payAccGroupName;
        //payment info
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        DB::beginTransaction();
        \App\Services\InvoiceHistory::snapshot($invoiceNo);
        try {
            // keep the original cost price, otherwise profit reports break
            $oldCost = Stock::where('invoice_no', $invoiceNo)->pluck('purchase_price', 'product_id');
            // Delete multiple rows from the stocks table where invoice_no matches
            Stock::where('invoice_no', $invoiceNo)->delete();

            // Delete multiple rows from the finance_transactions table where invoice_no matches
            FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

            $salesProductData = [];
            foreach ($request->get('table_product_id') as $key => $productId) {
                $warehouseId = $request->input('table_warehouse_id')[$key];
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = (float) $request->input('table_product_discount')[$key];
                $stockTotal = (float) $request->input('table_product_cart_amount')[$key];
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                // FEFO batch split (old rows were deleted above, so their batches are free again)
                $allocations = BatchAllocator::allocate((int) $productId, (float) $stockQuantity);
                $lastIndex = count($allocations) - 1;
                $remainingTotal = $stockTotal;
                $remainingDiscount = $stockDiscount;

                foreach ($allocations as $i => $alloc) {
                    $ratio = $stockQuantity > 0 ? $alloc['qty'] / $stockQuantity : 1;
                    $rowTotal = $i === $lastIndex ? $remainingTotal : round($stockTotal * $ratio, 2);
                    $rowDiscount = $i === $lastIndex ? $remainingDiscount : round($stockDiscount * $ratio, 2);
                    $remainingTotal = round($remainingTotal - $rowTotal, 2);
                    $remainingDiscount = round($remainingDiscount - $rowDiscount, 2);

                    $stockOut = new Stock();
                    $stockOut->warehouse_id = $alloc['warehouse_id'] ?? $warehouseId;
                    $stockOut->stock_date = $salesDate;
                    $stockOut->stock_type = 'Out';
                    $stockOut->delivery_challan_no = $deliveryChallanNumber;
                    $stockOut->invoice_no = $salesNumber;
                    $stockOut->product_id = $productId;
                    $stockOut->customer_id = $customerId;
                    $stockOut->purchase_price = ($oldCost[$productId] ?? 0) ?: ($product->purchase_price ?? 0);
                    $stockOut->stock_in_quantity = 0;
                    $stockOut->stock_out_quantity = $alloc['qty'];
                    $stockOut->stock_out_unit_price = $stockPrice;
                    $stockOut->stock_out_discount = $rowDiscount;
                    $stockOut->stock_out_total_amount = $rowTotal;
                    $stockOut->batch_no = $alloc['batch_no'];
                    $stockOut->expiry_date = $alloc['expiry_date'];
                    $stockOut->inv_discount = $totals['inv_discount'];
                    $stockOut->vat_rate = $totals['vat_rate'];
                    $stockOut->vat_amount = $totals['vat_amount'];
                    $stockOut->status = 1;
                    $stockOut->remarks = $remarks;
                    $stockOut->done_by = $done_by;
                    $stockOut->created_at = $createdAt;
                    $stockOut->save();
                }
                $salesProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, , Total:$stockTotal\n";
            }
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice:' . $salesNumber . ', ' . $salesProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            if ($givenAmount > 0) {
                $formatAmount = formatCurrency($givenAmount);

                // $narration[] = "Invoice:$purchaseNumber, $payAccName Payment To: $supplierName, Payment Amount:$formatAmount TK\n";
                // $payment_type = $payAccGroupName;
                // $narration = implode("\n", $narration);
                // echo $narration;

                if ($payAccGroupName == 'Bank Account') {
                    if ($cheque_type == 'Cheque') {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
                    } else {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
                    }
                } else if ($payAccGroupName == 'Mobile Bank') {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
                } else {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK $remarks\n";
                }

                $narration = implode("\n", $narration);
                echo $narration;

                $financeTransaction3 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $customerId,
                    'to_acc_name' => $payAccName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                $financeTransaction4 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $payAccountId,
                    'to_acc_name' => $customerName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
            DB::commit();
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber,
            'delivery_challan' => $deliveryChallanNumber,
        ]);
    }
    public function salesInvoiceDetails($invoiceNo)
    {
   
    //   dd($invoiceNo, $stockDate);  
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        
        // $customer_ids = $stocks->pluck('customer_id')->unique();
        // $acid = $customer_ids->first();
        $product_service_detail_id = $stocks[0]->product_service_detail_id;
        // dd($product_service_detail_id);
        $productServiceDetail = ProductServiceDetail::select('product_service_details.id as product_service_detail_id', 'product_service_details.service_number', 'product_services.id as product_services_id', 'product_services.product_id', 'product_services.service_location', 'products.product_name')
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)->first();

        // dd($productServiceDetail);
        $acid = $stocks[0]->customer_id;
        $ac_id = $acid;
        $start_date = $request->start_date ?? Carbon::now()->format('Y-m-d');
        $end_date = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date);
        $end_date22 = Carbon::parse($start_date)->subDay();
     // Fetch General Ledger Data
            $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2, $end_date2
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance = [];

            foreach ($general_ledger as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance[] = $entry;
            }

// dd($general_ledger);
            $general_ledgerpre = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2,$end_date22
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance2 = [];

            foreach ($general_ledgerpre as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance2[] = $entry;
            }
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();

        return view('pages.product.stock.sales_report_invoice_details', compact('stocks', 'customerPayment', 'paymentNarration', 'productServiceDetail','ledger_with_balance','ledger_with_balance2'));
    }
    
    public function salesInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoices)->get();
        $product_service_detail_id = $stocks[0]->product_service_detail_id;
        $productServiceDetail = ProductServiceDetail::select('product_service_details.id as product_service_detail_id', 'product_service_details.service_number', 'product_services.id as product_services_id', 'product_services.product_id', 'product_services.service_location', 'products.product_name')
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)->first();

        // dd($productServiceDetail);
        $acid = $stocks[0]->customer_id;
        $ac_id = $acid;
        // $start_date =$stockDate;
        // $end_date = $stockDate;
        $start_date = $request->start_date ?? Carbon::now()->format('Y-m-d');
        $end_date = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date);
        $end_date22 = Carbon::parse($start_date)->subDay();
     // Fetch General Ledger Data
            $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2, $end_date2
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance = [];

            foreach ($general_ledger as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance[] = $entry;
            }

        $customerPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();
        // 80mm thermal receipt by default; add ?a4=1 to the URL for the A4 invoice
        if (!request()->boolean('a4')) {
            $done_by = auth()->user()->name;
            $data['company_email'] = $companySetting->company_email;
            return PDF::loadView('pages.pdf.sales_report_invoice_wise_pdf_pos', compact('ledger_with_balance', 'productServiceDetail', 'stocks', 'invoices', 'customerPayment', 'paymentNarration', 'data', 'done_by'))
                ->setPaper([0, 0, 225, 900], 'portrait')
                ->stream(Carbon::now() . '-pos_invoice.pdf');
        }

        $pdf = PDF::loadView('pages.pdf.sales_report_invoice_wise_pdf', array('ledger_with_balance'=>$ledger_with_balance,'productServiceDetail' => $productServiceDetail, 'stocks' => $stocks, 'invoices' => $invoices, 'customerPayment' => $customerPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_invoice_wise_pdf', array('productServiceDetail' => $productServiceDetail, 'stocks' => $stocks, 'invoices' => $invoices, 'customerPayment' => $customerPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');


    }

    // Sales Customer Report ----------------------------------------------
    public function salesReportCustomerWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $acNames = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->orderBy('id', 'desc')->pluck('account_name', 'id')->all();
        return view('pages.product.stock.sales_report_customer_wise', compact('acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportCustomerWiseSearch($startDate, $endDate, $acNameID, $pdf)
    {
        $query = "
            SELECT 
            ft.invoice_no as invoice_no,
            ft.voucher_no as voucher_no,
            ft.voucher_date as voucher_date,
            ft.transaction_date as transaction_date,
            fa.account_name as account_name,
            fa.account_mobile as account_mobile,
            fa.account_address as account_address,
            ft.narration as narration,
            ft.type as type,
            ft.balance_type as balance_type,
            ft.amount as amount
            FROM `finance_transactions` as ft 
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='100020001'
            WHERE ft.type='SV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWiseSalesSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_report_customer_wise_pdf', array('dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }

    // Sales Customer Report ----------------------------------------------
    public function salesReportItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = []; // products are searched via AJAX (products.search); never load the whole catalogue
        $acNames = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->orderBy('id', 'desc')->pluck('account_name', 'id')->all();
        return view('pages.product.stock.sales_report_item_wise', compact('products', 'acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportItemWiseSearch($startDate, $endDate, $products, $acNameID, $pdf)
    {
        $query = "
            SELECT 
            ft.invoice_no as invoice_no,
            ft.voucher_no as voucher_no,
            ft.voucher_date as voucher_date,
            ft.transaction_date as transaction_date,
            fa.account_name as account_name,
            fa.account_mobile as account_mobile,
            fa.account_address as account_address,
            ft.narration as narration,
            ft.type as type,
            ft.balance_type as balance_type,
            ft.amount as amount
            FROM `finance_transactions` as ft 
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='100020001'
            WHERE ft.type='SV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWiseSalesSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_report_customer_wise_pdf', array('dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }


    // Sales Item Wise Profit Report ----------------------------------------------
    public function salesProfitItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = []; // products are searched via AJAX (products.search); never load the whole catalogue
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_item_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    public function salesProfitItemWiseSearch($startDate, $endDate, $productID, $pdf)
    {
        $SalesProfitItemWise = DB::connection()->select("CALL sp_SalesProfitItemWise(?, ?, ?)", array($startDate, $endDate, $productID));

        if ($pdf === "list") {
            return response()->json($SalesProfitItemWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_item_wise_pdf', ['salesProfitItemWise' => $SalesProfitItemWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }

    // Sales Invoice Wise Profit Report ----------------------------------------------
    public function salesProfitInvoiceWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = []; // products are searched via AJAX (products.search); never load the whole catalogue
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_invoice_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    public function salesProfitInvoiceWiseSearch($startDate, $endDate, $pdf)
    {
        $SalesProfitInvoiceWise = DB::connection()->select("CALL sp_SalesProfitInvoiceWise(?, ?)", array($startDate, $endDate));

        if ($pdf === "list") {
            return response()->json($SalesProfitInvoiceWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_invoice_wise_pdf', ['SalesProfitInvoiceWise' => $SalesProfitInvoiceWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }
    public function salesProfitInvoiceWiseDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();

        return view('pages.product.stock.sales_profit_invoice_wise_details', compact('stocks', 'customerPayment', 'paymentNarration'));
    }



public function salesDetailsReport(Request $request)
{
    $customer_id = $request->customer_id;
    //$invoice_no = $request->invoice_no;
 $product_id = $request->product_id;
 $customer_type_id = $request->type_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT 
                    product_id, 
                    ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) as ap
        '), 'ap.product_id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) as ft
        '), 'ft.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    // Apply filters
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    // if ($invoice_no) {
    //     $query->where('s.invoice_no', 'LIKE', '%' . $invoice_no . '%');
    // }

if ($product_id) {
    $query->where('p.id', $product_id);
}


if ($customer_type_id) {
    $query->where('c.customer_type', $customer_type_id);
}
    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            'c.customer_name',
            'p.product_name',
            's.stock_out_quantity as quantity',
            's.purchase_price',
            's.stock_out_unit_price as unit_price',
            DB::raw('ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

    $customers = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products = DB::table('products')->select('id','product_name')->get();
    $customer_types = DB::table('customer_types')->select('id','type_name')->get();
//dd($query);

    return view('pages.product.stock.sales_details', compact('sales','products', 'customers', 'customer_id', 'from_date', 'to_date','customer_types'));
}



public function salesDetailsPdf(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT 
                    product_id, 
                    ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) as ap
        '), 'ap.product_id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) as ft
        '), 'ft.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            'c.customer_name',
            'p.product_name',
            's.stock_out_quantity as quantity',
            's.purchase_price',
            's.stock_out_unit_price as unit_price',
            DB::raw('ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

   $pdf = PDF::loadView('pages.pdf.sales_details_pdf', compact('sales', 'from_date', 'to_date'))
              ->setPaper('a4');

    return $pdf->stream('sales-details.pdf'); // নতুন ট্যাবে দেখাবে
}


    

public function customerItemProfitReport(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('s.product_id', $product_id);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $report = $query->select(
            's.customer_id',
            'c.customer_name',
            's.product_id',
            'p.product_name',
            DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
            DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_purchase_price'),
            DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
            DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_sales_price'),
            DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
            DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
        )
        ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
        ->orderBy('c.customer_name')
        ->get();
$customers = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products = DB::table('products')->select('id','product_name')->get();
    return view('pages.product.stock.customer_item_profit_report', compact(
        'customers','products','report', 'from_date', 'to_date', 'customer_id', 'product_id'
    ));
}


public function customerItemProfitReportPdf(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('s.product_id', $product_id);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $report = $query->select(
            's.customer_id',
            'c.customer_name',
            's.product_id',
            'p.product_name',
            DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
            DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_purchase_price'),
            DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
            DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_sales_price'),
            DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
            DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
        )
        ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
        ->orderBy('c.customer_name')
        ->get();

    $pdf = PDF::loadView('pages.pdf.customer_item_profit_report_pdf', compact('report', 'from_date', 'to_date'))
              ->setPaper('a4');

    return $pdf->stream('customer-item-profit-report.pdf');
}
}
