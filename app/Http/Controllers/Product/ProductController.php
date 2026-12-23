<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\ProductType;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductBrand;
use App\Models\ProductFragrance;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;
use Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Yajra\DataTables\Facades\DataTables;




class ProductController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:read product|write product|create product', ['only' => ['index', 'show', 'data']]);
        $this->middleware('permission:create product', ['only' => ['create', 'store']]);
        $this->middleware('permission:write product', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:barcode print', ['only' => ['barcode_pdf']]);
    }

    public function barcode_pdf($id)
    {
        $productBarcode = Product::where('id', $id)->value('product_code');
        $pdf = PDF::loadView('pages.pdf.product_barcode_pdf', ['productBarcode' => $productBarcode]);
        $pdf->setPaper([0, 0, 144, 216]); // 2 inches x 3 inches (Width x Height in points)
        return $pdf->stream(Carbon::now() . '-product_barcode.pdf');
    }

    // The list is rendered with server-side DataTables (see data()), so 40k+ products never hit memory.
    public function index()
    {
        return view('pages.product.products.index');
    }

    // Server-side DataTables source for the product list
    public function data(Request $request)
    {
        $query = Product::query()
            ->leftJoin('product_types', 'product_types.id', '=', 'products.type_id')
            ->leftJoin('product_categories', 'product_categories.id', '=', 'products.category_id')
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->select(
                'products.id', 'products.product_name', 'products.generic_name', 'products.manufacturer',
                'products.dosage_form', 'products.strength', 'products.product_code', 'products.status',
                'products.purchase_price', 'products.sales_price',
                'products.is_prescription_required', 'products.is_controlled_drug',
                'product_types.type_name', 'product_categories.category_name', 'product_units.unit_name'
            );

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('products.status', $request->status === 'Active' ? 1 : 0);
        }

        $canBarcode = auth()->user()->can('barcode print');
        $canRead = auth()->user()->can('read product');
        $canWrite = auth()->user()->can('write product');

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $term = trim((string) data_get($request->input('search'), 'value', ''));
                if ($term !== '') {
                    $q->where(function ($w) use ($term) {
                        // code/barcode use the index (prefix match); names use contains
                        $w->where('products.product_code', 'like', $term . '%')
                            ->orWhere('products.barcode', 'like', $term . '%')
                            ->orWhere('products.product_name', 'like', '%' . $term . '%')
                            ->orWhere('products.generic_name', 'like', '%' . $term . '%')
                            ->orWhere('products.manufacturer', 'like', '%' . $term . '%');
                    });
                }
            })
            ->editColumn('product_name', function ($p) {
                $html = e($p->product_name);
                if ($p->strength || $p->dosage_form) {
                    $html .= ' <small class="text-muted">' . e(trim($p->strength . ' ' . $p->dosage_form)) . '</small>';
                }
                if ($p->is_controlled_drug) {
                    $html .= ' <span class="badge badge-light-danger">Controlled</span>';
                } elseif ($p->is_prescription_required) {
                    $html .= ' <span class="badge badge-light-warning">Rx</span>';
                }
                return $html;
            })
            ->editColumn('status', function ($p) {
                return '<div class="badge badge-light-' . ($p->status == 1 ? 'success' : 'info') . '">'
                    . ($p->status == 1 ? 'Active' : 'Disabled') . '</div>';
            })
            ->addColumn('actions', function ($p) use ($canBarcode, $canRead, $canWrite) {
                $html = '<div class="d-flex flex-row-reverse">';
                if ($canBarcode) {
                    $html .= '<a class="btn btn-sm btn-primary py-2 mx-1" target="_blank" href="' . route('barcode_pdf', $p->id) . '">Barcode Print</a>';
                }
                if ($canRead) {
                    $html .= '<a class="btn btn-sm btn-info py-2 mx-1" href="' . route('products.show', $p->id) . '">View</a>';
                }
                if ($canWrite) {
                    $html .= '<a class="btn btn-sm py-2 mx-1" style="background-color:#0981AA; color:white !important;" href="' . route('products.edit', $p->id) . '">Edit</a>';
                }
                return $html . '</div>';
            })
            ->orderColumn('product_name', 'products.product_name $1')
            ->orderColumn('product_code', 'products.product_code $1')
            ->rawColumns(['product_name', 'status', 'actions'])
            ->toJson();
    }

    // Lightweight AJAX product search for select2 (replaces loading every product into a <select>).
    // GET ?q=term&saleable=1&purchaseable=1&page=1
    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $perPage = 30;

        $query = Product::query()
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->where('products.status', 1)
            ->select(
                'products.id', 'products.product_name', 'products.product_code', 'products.generic_name',
                'products.strength', 'products.dosage_form', 'products.is_prescription_required',
                'products.is_controlled_drug', 'product_units.unit_name'
            );

        if ($request->boolean('saleable')) {
            $query->where('products.is_saleable', 1);
        }
        if ($request->boolean('purchaseable')) {
            $query->where('products.is_purchaseable', 1);
        }

        if ($term !== '') {
            $query->where(function ($w) use ($term) {
                $w->where('products.product_code', 'like', $term . '%')
                    ->orWhere('products.barcode', 'like', $term . '%')
                    ->orWhere('products.product_name', 'like', '%' . $term . '%')
                    ->orWhere('products.generic_name', 'like', '%' . $term . '%');
            });
            // exact code/barcode hits first, then name prefix
            $query->orderByRaw('(products.product_code = ? OR products.barcode = ?) DESC', [$term, $term])
                ->orderByRaw('(products.product_name LIKE ?) DESC', [$term . '%']);
        }

        $page = $query->orderBy('products.product_name')->paginate($perPage);

        return response()->json([
            'results' => $page->getCollection()->map(function ($p) {
                $label = $p->product_name;
                if ($p->strength || $p->dosage_form) {
                    $label .= ' ' . trim($p->strength . ' ' . $p->dosage_form);
                }
                if ($p->generic_name) {
                    $label .= ' [' . $p->generic_name . ']';
                }
                $label .= ' (Code: ' . $p->product_code . ')';
                return [
                    'id' => $p->id,
                    'text' => $label,
                    'rx' => (int) $p->is_prescription_required,
                    'controlled' => (int) $p->is_controlled_drug,
                ];
            })->values(),
            'pagination' => ['more' => $page->hasMorePages()],
        ]);
    }

    // Other brands with the same generic name (substitute / alternative medicines)
    public function alternatives($id)
    {
        $product = Product::findOrFail($id);
        if (!$product->generic_name) {
            return response()->json([]);
        }
        $alts = Product::where('generic_name', $product->generic_name)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->select('id', 'product_name', 'strength', 'dosage_form', 'manufacturer', 'sales_price')
            ->orderBy('sales_price')
            ->limit(50)
            ->get();
        return response()->json($alts);
    }


    public function create()
    {
        $allSuppliers = Supplier::pluck('supplier_name', 'id')->all();
        $allProductTypes = ProductType::pluck('type_name', 'id')->all();

        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        // $allCategories = ProductCategory::select('id', 'category_name', 'category_code')->get();
        // $allCategories = ProductCategory::all()->pluck('id', 'category_name', 'category_code');
        // $allCategories = ProductCategory::all()->mapWithKeys(function ($item) {
        //     return [
        //         $item->id => $item->category_name . ' (' . $item->category_code . ')',
        //     ];
        // })->toArray();


        $allSubCategories = ProductSubCategory::pluck('sub_category_name', 'id')->all();
        $allProductFragrances = ProductFragrance::pluck('fragrance_name', 'id')->all();
        $allBrands = ProductBrand::pluck('brand_name', 'id')->all();
        $allColors = ProductColor::pluck('color_name', 'id')->all();
        $allSizes = ProductSize::pluck('size_name', 'id')->all();
        $allUnits = ProductUnit::pluck('unit_name', 'id')->all();


        // Get the latest category code
        $latestCode = ProductCategory::orderBy('category_code', 'desc')->value('category_code');
        if ($latestCode) {
            $nextNumber = (int) $latestCode + 1;
        } else {
            $nextNumber = 1;
        }
        // Format to 3-digit code
        $newCode = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // dd($allCategories);

        return view('pages.product.products._product-add', compact('newCode', 'allSuppliers', 'allProductTypes', 'allProductFragrances', 'allCategories', 'allSubCategories', 'allBrands', 'allColors', 'allSizes', 'allUnits'));
    }


    public function store(Request $request)
    {

        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'product_name' => 'required',
            'unit_id' => 'required',
        ]);

        // $request->validator([
        //     'product_name' => 'required|string|max:255',
        //     'unit_id' => 'required',
        // ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $input = $request->all();

        // dd($input);
        if ($request->hasfile('product_image1')) {
            $image = $request->file('product_image1');
            $name = date('d-m-Y-H-i-s') . '_' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image1'] = $image_path;
        }
        if ($request->hasfile('product_image2')) {
            $image = $request->file('product_image2');
            $name = date('d-m-Y-H-i-s') . '-' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image2'] = $image_path;
        }

        $input['pack_size'] = empty($input['pack_size']) ? 0 : $input['pack_size'];
        $input['is_purchaseable'] = empty($input['is_purchaseable']) ? 0 : $input['is_purchaseable'];
        $input['is_saleable'] = empty($input['is_saleable']) ? 0 : $input['is_saleable'];
        $input['is_produceable'] = empty($input['is_produceable']) ? 0 : $input['is_produceable'];
        $input['is_consumable'] = empty($input['is_consumable']) ? 0 : $input['is_consumable'];
        $input['is_prescription_required'] = empty($input['is_prescription_required']) ? 0 : 1;
        $input['is_controlled_drug'] = empty($input['is_controlled_drug']) ? 0 : 1;
        if (!empty($input['is_controlled_drug'])) {
            $input['is_prescription_required'] = 1; // controlled drugs always need a prescription
        }
        //  $input['status'] = empty($input['status']) ? 1 : $input['status'];

        Product::create($input);
        return redirect()->route('products.index')->with([
            'message' => 'Product has been create successfully !',
            'alert-type' => 'success'
        ]);
    }


    public function show($id)
    {
        $product = Product::leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
            ->leftJoin('product_types', 'product_types.id', '=', 'products.type_id')
            ->leftJoin('product_fragrances', 'product_fragrances.id', '=', 'products.fragrance_id')
            ->leftJoin('product_categories', 'product_categories.id', '=', 'products.category_id')
            ->leftJoin('product_sub_categories', 'product_sub_categories.id', '=', 'products.sub_category_id')
            ->leftJoin('product_brands', 'product_brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.size_id')
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->select('products.*', 'suppliers.supplier_name', 'product_types.type_name', 'product_fragrances.fragrance_name', 'product_categories.category_name', 'product_sub_categories.sub_category_name', 'product_brands.brand_name', 'product_colors.color_name', 'product_sizes.size_name', 'product_units.unit_name')
            ->orderby('id', 'desc')->find($id);

        // dd($product);

        return view('pages.product.products._product-show', compact('product'));
    }


    public function edit(Product $product)
    {
        $allSuppliers = Supplier::pluck('supplier_name', 'id')->all();
        $allProductTypes = ProductType::pluck('type_name', 'id')->all();
        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        $allSubCategories = ProductSubCategory::pluck('sub_category_name', 'id')->all();
        $allProductFragrances = ProductFragrance::pluck('fragrance_name', 'id')->all();
        $allBrands = ProductBrand::pluck('brand_name', 'id')->all();
        $allColors = ProductColor::pluck('color_name', 'id')->all();
        $allSizes = ProductSize::pluck('size_name', 'id')->all();
        $allUnits = ProductUnit::pluck('unit_name', 'id')->all();

        return view('pages.product.products._product-update', compact('product', 'allSuppliers', 'allProductTypes', 'allProductFragrances', 'allCategories', 'allSubCategories', 'allBrands', 'allColors', 'allSizes', 'allUnits'));
    }


    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_name' => 'required',
            'unit_id' => 'required',
        ]);

        // $request->validator([
        //     'product_name' => 'required|string|max:255',
        //     'unit_id' => 'required',
        // ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $input = $request->all();
        // dd($input);

        if ($request->hasfile('product_image1')) {
            $image = $request->file('product_image1');
            $name = date('d-m-Y-H-i-s') . '_' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image1'] = $image_path;
        }
        if ($request->hasfile('product_image2')) {
            $image = $request->file('product_image2');
            $name = date('d-m-Y-H-i-s') . '-' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image2'] = $image_path;
        }
        $input['pack_size'] = empty($input['pack_size']) ? 0 : $input['pack_size'];
        $input['is_purchaseable'] = empty($input['is_purchaseable']) ? 0 : $input['is_purchaseable'];
        $input['is_saleable'] = empty($input['is_saleable']) ? 0 : $input['is_saleable'];
        $input['is_produceable'] = empty($input['is_produceable']) ? 0 : $input['is_produceable'];
        $input['is_consumable'] = empty($input['is_consumable']) ? 0 : $input['is_consumable'];
        $input['is_prescription_required'] = empty($input['is_prescription_required']) ? 0 : 1;
        $input['is_controlled_drug'] = empty($input['is_controlled_drug']) ? 0 : 1;
        if (!empty($input['is_controlled_drug'])) {
            $input['is_prescription_required'] = 1; // controlled drugs always need a prescription
        }
        $input['is_serviceable'] = empty($input['is_serviceable']) ? 0 : $input['is_serviceable'];
        //  $input['order'] = empty($input['order']) ? 1 : $input['order'];
        //  $input['status'] = empty($input['status']) ? 1 : $input['status'];
        //  dd($input);

        $product->update($input);

        return redirect()->route('products.index')->with([
            'message' => 'Product has been updated successfully!',
            'alert-type' => 'success'
        ]);
    }

    // imageDestroy 1
    public function imageDestroy1($id)
    {
        $product = Product::find($id);
        if ($product->product_image1 != Null) {
            Storage::delete($product->product_image1);
            $product->product_image1 = Null;
            $product->save();
        }
        return redirect()->route('admin.products.edit', $product->id)->with([
            'message' => 'product image1 storage successfully deleted. !',
            'alert-type' => 'danger'
        ]);
    }
    // imageDestroy 2
    public function imageDestroy2($id)
    {
        $product = Product::find($id);
        if ($product->product_image2 != Null) {
            Storage::delete($product->product_image2);
            $product->product_image2 = Null;
            $product->save();
        }
        return redirect()->route('admin.products.edit', $product->id)->with([
            'message' => 'product image2 storage successfully deleted. !',
            'alert-type' => 'danger'
        ]);
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }

    // table select destroy
    public function massDestroy()
    {
        Product::whereIn('id', request('ids'))->delete();
        return response()->noContent();
    }

    // public function getCategoryCode($id)
    // {
    //     $category = DB::table('product_categories')->where('id', $id)->first();

    //     if ($category) {
    //         return response()->json(['category_code' => $category->category_code]);
    //     } else {
    //         return response()->json(['error' => 'Category not found'], 404);
    //     }
    // }

    // public function getCategoryCode($id)
    // {
    //     $category = DB::table('product_categories')->where('id', $id)->first();

    //     if ($category) {
    //         return response()->json(['category_code' => $category->category_code]);
    //     } else {
    //         return response()->json(['error' => 'Category not found'], 404);
    //     }
    // }

    public function getCategoryCode($id)
    {
        // $data = ProductCategory::where('id', $id)->get();
        $categoryCode = ProductCategory::where('id', $id)->value('category_code');

        return response()->json(['category_code' => $categoryCode]);

        // return response()->json($categoryCode);
    }

    public function getSubCategoryCode($id)
    {
        $subCategoryCode = ProductSubCategory::where('id', $id)->value('sub_category_code');
        return response()->json(['sub_category_code' => $subCategoryCode]);
    }



    public function getNextProductCode($catID, $subCatID)
    {
        $lastCode = DB::table('products')
            ->where('category_id', $catID)
            ->where('sub_category_id', $subCatID)
            ->whereRaw("product_code REGEXP '^[0-9]{9}$'") // Matches 9-digit code like 020020002
            ->selectRaw("MAX(CAST(RIGHT(product_code, 4) AS UNSIGNED)) as max_code")
            ->value('max_code');

        $nextCode = str_pad(((int)$lastCode + 1), 4, '0', STR_PAD_LEFT);

        return response()->json(['product_code' => $nextCode]);
    }

    
    public function getColors()
    {
        $colors = ProductColor::orderBy('color_name', 'asc')->pluck('color_name', 'id')->all();
        return response()->json($colors);
    }


    public function getSizes()
    {
        $sizes = ProductSize::orderBy('size_name', 'asc')->pluck('size_name', 'id')->all();
        return response()->json($sizes);
    }


    public function getUnits()
    {
        $units = ProductUnit::orderBy('unit_name', 'asc')->pluck('unit_name', 'id')->all();
        return response()->json($units);
    }










    public function getFragrances()
    {
        $fragrances = ProductFragrance::orderBy('fragrance_name', 'asc')->pluck('fragrance_name', 'id')->all();
        return response()->json($fragrances);
    }

    public function getBrands()
    {
        $brands = ProductBrand::orderBy('brand_name', 'asc')->pluck('brand_name', 'id')->all();
        return response()->json($brands);
    }

    public function getTypes()
    {
        $types = ProductType::orderBy('type_name', 'asc')->pluck('type_name', 'id')->all();
        return response()->json($types);
    }

    public function getCategory()
    {
        $category = ProductCategory::orderBy('category_name', 'asc')->pluck('category_name', 'id')->all();
        return response()->json($category);
    }

    public function getSubCategory()
    {
        $sub_category = ProductSubCategory::orderBy('sub_category_name', 'asc')->pluck('sub_category_name', 'id')->all();
        return response()->json($sub_category);
    }
}
