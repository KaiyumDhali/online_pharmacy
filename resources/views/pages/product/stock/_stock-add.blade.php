<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }

        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>
    <div class="container-fluid">
        <!-- Page Heading -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="p-0 m-0" id="purchaseForm" method="POST" action="{{ route('purchase.store') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="row ">
                <!-- Product Add to card Content Row -->
                <div class="col-md-8">

                    <div class="row">
                        {{-- select product --}}
                        <div class="col-md-12 card shadow">
                            <div class="card-header px-2 mx-0">
                                <div class="d-sm-flex align-items-center justify-content-between">
                                    <h1 class="h3 mb-0 text-gray-800">{{ __('Purchase') }}</h1>
                                </div>
                            </div>
                            <div class="card-body py-3 px-2 mx-0">
                                <div class="col-md-12 pb-3">
                                    <div class="row">
                                        <div class="form-group col-md-2 pt-0 pb-2">
                                            <label class="required">{{ __('Purchase Date') }}</label>
                                            <input type="date"
                                                class="form-control form-control-sm form-control-solid"
                                                id="voucher_date" name="voucher_date" value="" required />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <label>{{ __('Select Supplier') }}</label>
                                                    <select id="changeSupplier" class="form-control form-control-sm"
                                                        name="supplier_id" data-control="select2"
                                                        data-placeholder="Select Supplier" required>
                                                        <option></option>
                                                        @foreach ($supplierAccounts as $supplierAccount)
                                                            <option value="{{ $supplierAccount->id }}">
                                                                {{ $supplierAccount->account_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <a href="#"
                                                    class="btn btn-sm btn-flex btn-light-primary ms-2 mt-5"
                                                    data-bs-toggle="modal" data-bs-target="#add_supplier_modal">
                                                    Add
                                                </a>
                                            </div>
                                        </div>
                                            <div class="form-group col-md-4 ">
                                            <label>{{ __('Select Warehouse') }}</label>
                                            <select id="warehouseId" class="form-select form-select-sm"
                                                name="warehouse_id" data-control="select2" data-hide-search="false">
                                                <option value="" disabled selected>Select Warehouse</option>
                                                @foreach ($warehouses as $warehouse)
                                                    <option value="{{ $warehouse->id }}">
                                                        {{ $warehouse->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                    

                                        <div class="form-group col-md-6 my-3">
                                            <label>{{ __('Select Product') }}</label>
                                            <select id="changeProduct" class="form-select form-select-sm"
                                                name="product_id">
                                                <option selected disabled>Select Product</option>
                                            </select>
                                        </div>
                                         <div class="form-group col-md-6 my-3">
                                            <label for="order">{{ __('Product Name') }}</label>
                                            <input type="text"
                                                class="form-control form-control-sm form-control-solid" readonly
                                                id="product_name" name="product_name " />
                                        </div>
                                    </div>
                                    @include('pages.product.stock._rack-shelf')
<div class="row ">
                                        <!-- Existing Fields -->
                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Code') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" readonly id="product_code" name="product_code" />
                                        </div>
                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Unit Name') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" readonly id="purchase_unit" name="purchase_unit" />
                                        </div>
                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Price (Per Unit)') }}</label>
                                            <input type="text" class="form-control form-control-sm" id="purchase_price" name="purchase_price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Present Stock') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" id="present_stock" name="present_stock" readonly />
                                        </div>
                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Quantity') }}</label>
                                            <input type="text" class="form-control form-control-sm" id="productQuantity" name="quantity" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>
                                        <div class="form-group col-md-2 my-3">
                                            <label for="order">{{ __('Amount') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" id="quantityAmount" name="Amount" value="0" readonly />
                                        </div>

                                        <!-- Discount Fields -->
                                        <div class="form-group col-md-2 my-3">
                                            <label class="">Discount Type</label>
                                            <select class="form-select form-select-sm" data-control="select2" name="type" id="percentageType">
                                                <option value="">--Select Type--</option>
                                                <option value="1" selected>Fixed</option>
                                                <option value="2">Percentage</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2 d-none my-3" id="percentageInputContainer">
                                            <label class=""><span class="">Percentage</span></label>
                                            <input type="text" class="form-control form-control-sm" name="percentage" id="percentageInput" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3" id="amountInputContainer">
                                            <label class=""><span>Discount</span></label>
                                            <input type="text" class="form-control form-control-sm" id="discount" name="discount" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>

                                         <!-- Radio Button -->
                                        <div class="form-group col-md-2 my-3">
                                            <label class="d-block">{{ __('Include Batch & Expiry') }}</label>
                                            <input type="checkbox" id="includeBatchExpiry" name="batch_expiry" value="1">
                                        </div>

                                        <!-- Hidden Batch and Expiry Fields -->
                                        <div class="form-group col-md-2 my-3 d-none" id="batchNoField">
                                            <label for="batch_no">{{ __('Batch No') }}</label>
                                            <input type="text" class="form-control form-control-sm" id="batch_no" name="batch_no">
                                        </div>

                                        <div class="form-group col-md-2 my-3 d-none" id="expiryDateField">
                                            <label for="expiry_date">{{ __('Expiry Date') }}</label>
                                            <input type="date" class="form-control form-control-sm" id="expiry_date" name="expiry_date">
                                        </div>


                                        <div class="form-group col-md-2 my-3">
                                            <button type="button" id="addProduct" class="btn btn-sm px-5 mt-6" style="background:var(--ph-primary); color:white !important;">{{ __('Add to Cart') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- add to product --}}
                        <div class="col-md-12 card shadow my-5 px-5">
                            <div id="cart_product">
                                <table id="product_add" class="table table-bordered mt-4">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>WH.ID</th>
                                        <th>P.ID</th>
                                        <th>batch_no</th>
                                        <th>expiry_date</th>
                                        <th>Product Name</th>
                                        <th>Unit</th>
                                        <th class="w-100px">Quantity</th>
                                        <th>Purchase Price</th>
                                        <th>Discount</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </table>
                                <table id="sumAmountShow" class="table table-bordered">

                                </table>
                                <table id="hidden_rows" style="display:none;"></table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--  Purchase Summary Content Row -->
                <div class="col-md-4">
                    <div class="card shadow px-10 pb-8 ms-0 ms-md-5">
                        <div class="card-header my-3 mx-0 px-2">
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <h1 class="h3 mb-0 text-gray-800">{{ __('Purchase Summary') }}</h1>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="order">{{ __('Product Total Amount') }}</label>
                            <input type="number" class="form-control form-control-sm form-control-solid"
                                id="netTotalAmount" name="netTotalAmount" value=0 readonly />
                        </div>
                        {{-- <div class="card-body px-0 pb-2 d-flex align-items-center">
                        <div class="flex-grow-1 pt-2">
                            <label>{{ __('Select Supplier') }}</label>
                            <select id="changeSupplier" class="form-control form-control-sm" name="supplier_id"
                                data-control="select2" data-placeholder="Select Supplier" required>
                                <option></option>
                                @foreach ($supplierAccounts as $supplierAccount)
                                    <option value="{{ $supplierAccount->id }}">
                                        {{ $supplierAccount->account_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                            data-bs-toggle="modal" data-bs-target="#add_supplier_modal">
                            Add
                        </a>
                    </div> --}}

                        {{-- <div class="card p-5 mb-4 d-none" id="supplierInfo">
                        <label for="" id="supplierAdd4"></label>
                        <label for="" id="supplierAdd5"></label>
                        <label for="" id="supplierAdd"></label>
                        <label for="" id="supplierAdd2"></label>
                        <label for="" id="supplierAdd3"></label>
                    </div> --}}

                        <div class="form-group">
                            <label for="order">{{ __('Supplier Invoice No.') }}</label>
                            <input type="text" class="form-control form-control-sm" id=""
                                name="supplier_invoice_no" value="" />
                        </div>

                        <div class="card card-flush h-xl-100 my-3">
                            <!--begin::Header-->
                            <div class="card-header py-0">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-800">Payment Method</span>
                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0">
                                <!--begin::Nav-->
                                <ul class="nav nav-pills nav-pills-custom my-0">
                                    <!--begin::Item-->
                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <!--begin::Link-->
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2 active"
                                            id="kt_stats_widget_16_tab_link_1" data-bs-toggle="pill"
                                            href="#kt_stats_widget_16_tab_1" data-value="Cash">
                                            <!--begin::Icon-->
                                            <div class="nav-icon">
                                                <i class="fa-solid fa-bangladeshi-taka-sign pb-2"
                                                    style="font-size: 20px;"></i>
                                            </div>
                                            <!--end::Icon-->
                                            <!--begin::Title-->
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">Cash</span>
                                            <!--end::Title-->
                                            <!--begin::Bullet-->
                                            <span
                                                class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                            <!--end::Bullet-->
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                    <!--begin::Item-->
                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <!--begin::Link-->
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                            id="kt_stats_widget_16_tab_link_2" data-bs-toggle="pill"
                                            href="#kt_stats_widget_16_tab_2" data-value="Bank">
                                            <!--begin::Icon-->
                                            <div class="nav-icon">
                                                <i class="fa-solid fa-building-columns pb-2"
                                                    style="font-size: 20px;"></i>
                                            </div>
                                            <!--end::Icon-->
                                            <!--begin::Title-->
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">Bank</span>
                                            <!--end::Title-->
                                            <!--begin::Bullet-->
                                            <span
                                                class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                            <!--end::Bullet-->
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                    <!--begin::Item-->
                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <!--begin::Link-->
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                            id="kt_stats_widget_16_tab_link_3" data-bs-toggle="pill"
                                            href="#kt_stats_widget_16_tab_3" data-value="mBank">
                                            <!--begin::Icon-->
                                            <i class="fa-solid fa-mobile pb-2" style="font-size: 20px;"></i>
                                            <!--end::Icon-->
                                            <!--begin::Title-->
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">mBank</span>
                                            <!--end::Title-->
                                            <!--begin::Bullet-->
                                            <span
                                                class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                            <!--end::Bullet-->
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                </ul>
                                <!--end::Nav-->
                                <!--begin::Tab Content-->
                                <div class="tab-content">
                                    {{-- <div class="form-group">
                                    <label>{{ __('Receive Account') }}</label>
                                    <select id="changeAccountsName" class="form-control form-control-sm" name="receive_account"
                                        data-control="select2" data-placeholder="Select Payment Account">
                                        <option></option>
                                        @foreach ($toAccounts as $toAccount)
                                            <option value="{{ $toAccount->id }}">
                                                {{ $toAccount->account_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div> --}}

                                    <div class="form-group">
                                        <label>{{ __('From Account') }}</label>
                                        <select id="changeAccountsName" class="form-control form-control-sm"
                                            name="pay_account" data-control="select2"
                                            data-placeholder="Select Payment Account">
                                            <option></option>
                                            @foreach ($fromAccounts as $fromAccount)
                                                <option value="{{ $fromAccount->id }}">
                                                    {{ $fromAccount->account_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!--begin::Tap cash pane-->
                                    {{-- <div class="tab-pane fade show active" id="kt_stats_widget_16_tab_1">
                                    
                                </div> --}}
                                    <!--end::Tap pane-->
                                    <!--begin::Tap bank pane-->
                                    <div class="tab-pane fade" id="kt_stats_widget_16_tab_2">
                                        {{-- <div class="form-group">
                                        <label>{{ __('Select Bank') }}</label>
                                        <select id="" class="form-control form-control-sm" name="bank_name"
                                            data-control="select2" data-placeholder="Select Bank">
                                            <option value="">Select Bank</option>
                                            <option value="Shahjalal Islami Bank Limited">Shahjalal Islami Bank
                                                Limited</option>
                                            <option value="Islami Bank Bangladesh Ltd">Islami Bank Bangladesh Ltd
                                            </option>
                                            <option value="Dutch Bangla Bank">Dutch Bangla Bank</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('Select Branch') }}</label>
                                        <select id="" class="form-control form-control-sm" name="branch_name"
                                            data-control="select2" data-placeholder="Select Branch">
                                            <option value="">Select Branch</option>
                                            <option value="Gulshan Branch">Gulshan Branch</option>
                                            <option value="Dhanmondi Branch">Dhanmondi Branch</option>
                                            <option value="Banani Branch">Banani Branch</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="returnAmount">A/C No</label>
                                        <input type="text" class="form-control form-control-sm" name="ac_no"
                                            value="0"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                    </div> --}}
                                        <div class="form-group">
                                            <label>{{ __('Select Type') }}</label>
                                            <select id="chequeType" class="form-control form-control-sm"
                                                name="cheque_type" data-control="select2"
                                                data-placeholder="Select Cheque Type">
                                                <option value="">Select Type</option>
                                                <option value="Cheque">Cheque </option>
                                                <option value="Cash Deposit">Cash Deposit </option>
                                                <option value="Online">Online</option>
                                                <option value="CHT">CHT</option>
                                                <option value="RTGS">RTGS</option>
                                            </select>
                                        </div>
                                        <div id="bankInfo" class="d-none">
                                            <div class="form-group">
                                                <label for="returnAmount">Cheque No</label>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="cheque_no" value="0" />
                                            </div>
                                            <div class="form-group">
                                                <label for="">Cheque Date</label>
                                                <input type="date" class="form-control form-control-sm"
                                                    name="cheque_date" />
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Tap pane-->
                                    <!--begin::Tap mobile bank pane-->
                                    <div class="tab-pane fade" id="kt_stats_widget_16_tab_3">
                                        <div class="form-group">
                                            <label>{{ __('Select Mobile Bank') }}</label>
                                            <select id="" class="form-control form-control-sm"
                                                name="mobile_bank_name" data-control="select2"
                                                data-placeholder="Select Mobile Bank">
                                                <option value="">Select Mobile Bank</option>
                                                <option value="bKash">bKash</option>
                                                <option value="Nagad">Nagad</option>
                                                <option value="Rocket">Rocket</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Mobile Number</label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="mobile_number" value="0" />
                                        </div>
                                        <div class="form-group">
                                            <label for="">Transaction ID</label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="transaction_id" value="0" />
                                        </div>
                                    </div>
                                    <!--end::Tap pane-->


                                    <div class="d-flex gap-3">
                                        <div class="form-group">
                                            <label for="vatRate">{{ __('VAT Rate (%)') }}</label>
                                            <input type="text" class="form-control form-control-sm" id="vatRate"
                                                name="vatRate" value="0" oninput="calculateVAT()" />
                                        </div>
                                        <div class="form-group">
                                            <label for="vatAmount">{{ __('VAT Amount') }}</label>
                                            <input type="text" class="form-control form-control-sm" id="vatAmount"
                                                name="vatAmount" value="0" readonly />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="totalWithVat"><span id=""></span>Total with VAT
                                            Amount</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="totalWithVat" name="totalWithVat" value="0" readonly />
                                    </div>

                                    <div class="form-group">
                                        <label for="invDiscount">{{ __('Invoice Discount') }}</label>
                                        <input type="number" class="form-control form-control-sm" id="invDiscount"
                                            name="invDiscount" value="0" oninput="calculateVAT()">
                                    </div>

                                    <div class="form-group">
                                        <label for="netPayable">{{ __('Net Payable') }}</label>
                                        <input type="number" class="form-control form-control-sm" id="netPayable"
                                            name="netPayable" value="0" readonly oninput="">
                                    </div>

                                    <div class="form-group">
                                        <label for="givenAmount">{{ __('Paid Amount') }}</label>
                                        <input type="number" class="form-control form-control-sm" id="givenAmount"
                                            name="givenAmount" value="0"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>

                                    <div class="form-group">
                                        <label for="returnAmount"><span id="dueOrReturn"></span> Amount</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="returnAmount" name="returnAmount" value="0" readonly />
                                    </div>


                                </div>
                                <!--end::Tab Content-->
                            </div>
                            <!--end: Card Body-->
                        </div>
                        <div class="form-group">
                            <label for="remarks">{{ __('Remarks') }}</label>
                            <input type="text" class="form-control form-control-sm" id="remarks"
                                name="remarks" />
                        </div>
                        <button type="submit" id="submitBtn"
                            class="btn btn-sm px-5 mt-5" style="background:var(--ph-primary); color:white !important;"
                            >{{ __('Purchase') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>




    {{-- add new supplier modal --}}
    <div class="modal fade" id="add_supplier_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Supplier</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                    <form id="kt_ecommerce_add_category_form"
                        class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="{{ route('suppliers.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::General options-->
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class="form-label">Supplier Code</label>
                                            <input type="text" name="supplier_code"
                                                class="form-control form-control-sm mb-2" placeholder="Supplier Code"
                                                value="">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class="required form-label">Supplier Name</label>
                                            <input type="text" name="supplier_name"
                                                class="form-control form-control-sm mb-2" placeholder="Supplier Name"
                                                value="" required>
                                            <input type="text" class="form-control form-control-sm"
                                                name="sumite_type" value="1" hidden>
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class="required form-label">Supplier Mobile</label>
                                            <input type="text" name="supplier_mobile"
                                                class="form-control form-control-sm mb-2"
                                                placeholder="Supplier Mobile" value="" required>
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class=" form-label">Supplier Email</label>
                                            <input type="text" name="supplier_email"
                                                class="form-control form-control-sm mb-2" placeholder="Supplier Email"
                                                value="">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class="form-label">Supplier Address</label>
                                            <input type="text" name="supplier_address"
                                                class="form-control form-control-sm mb-2"
                                                placeholder="Supplier Address" value="">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class=" form-label">Status</label>
                                            <select class="form-select form-select-sm" data-control="select2"
                                                name="status">
                                                <option value="">--Select Status--</option>
                                                <option value="1" selected>Active</option>
                                                <option value="0">Disable</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--end::General options-->
                            <div class="text-center pt-5">
                                <button class="btn btn-sm btn-success me-5" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" id="kt_ecommerce_add_category_submit"
                                    class="btn btn-sm btn-primary ">
                                    <span class="indicator-label">Save</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <!--end::Button-->
                            </div>
                        </div>
                        <!--end::Main column-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
    </div>
    <!--end::Unit Modal - Create App-->

</x-default-layout>


<script type="text/javascript">
    function calculateVAT() {
        const vatRate = parseFloat(document.getElementById('vatRate').value) || 0;
        const netTotalAmount = parseFloat(document.getElementById('netTotalAmount').value) || 0;
        const invDiscount = parseFloat(document.getElementById('invDiscount').value) || 0;

        // Calculate VAT amount
        const vatAmount = (vatRate / 100) * netTotalAmount;
        const totalWithVat = netTotalAmount + vatAmount;

        const netPayable = totalWithVat - invDiscount;

        // Display VAT amount
        document.getElementById('vatAmount').value = vatAmount.toFixed(2); // Format to 2 decimal places
        document.getElementById('totalWithVat').value = totalWithVat.toFixed(2); // Format to 2 decimal places
        document.getElementById('netPayable').value = netPayable.toFixed(2); // Format to 2 decimal places
    }



    document.getElementById("purchaseForm").addEventListener("keydown", function(event) {
        // Check if the pressed key is Enter
        if (event.key === "Enter") {
            // Prevent default form submission
            event.preventDefault();
        }
    });
    document.getElementById("submitBtn").addEventListener("click", function(event) {
        event.preventDefault(); // Stop the form from submitting immediately

        // Get the elements for validation
        var voucherDate = document.getElementById("voucher_date");
        var supplierSelect = document.getElementById("changeSupplier");
        var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
        var givenAmount = parseFloat(document.getElementById("givenAmount").value) || 0;
        var accountsName = document.getElementById("changeAccountsName");

        // 1st check: Voucher Date
        if (voucherDate.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Voucher Date Selected',
                text: 'Please select a voucher date before submitting the form.'
            });
        }
        // 2nd check: supplier
        else if (supplierSelect.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Supplier Selected',
                text: 'Please select a supplier before submitting the form.'
            });
        }
        // 3rd check: Product selection (ensure at least one product is selected)
        else if (productInputs.length === 0 || Array.from(productInputs).every(input => input.value === "")) {
            Swal.fire({
                icon: 'error',
                title: 'No Products Selected',
                text: 'Please select at least one product before submitting the form.'
            });
        }
        // 4th check: Given Amount > 0
        else if (givenAmount > 0 && accountsName.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Account Selected',
                text: 'Please select an account name before submitting the form.'
            });
        } else {
            // All checks passed: Show SweetAlert2 confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to submit the form?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'No, cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If Yes is clicked, submit the form
                    document.getElementById("purchaseForm").submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // If No is clicked, do nothing
                    Swal.fire(
                        'Cancelled',
                        'Your form submission has been cancelled.',
                        'error'
                    );
                }
            });
        }
    });
    // Function to fetch product details based on selected product ID
   function fetchProductDetails(productID) {
    $.ajax({
        url: 'productDetails/' + productID,
        type: "GET",
        dataType: "json",
        success: function (data) {
            if (data.product) {
                let product = data.product;
                let present_stock = (product.product_stock_sum_stock_in_quantity - product.product_stock_sum_stock_out_quantity).toFixed(2);

                $('#product_id_2').val(product.id);
                $('#product_name').val(product.product_name);
                $('#product_code').val(product.product_code);
                $('#purchase_unit').val(product.unit?.unit_name || '');
                $('#sales_price').val(product.sales_price);
                $('#purchase_price').val(product.purchase_price);
                $('#present_stock').val(present_stock);

                // warehouse list
                if (data.warehouses.length > 0) {
                    // শুধুমাত্র নামগুলো দেখাও
                    $('#warehouse_name').val(data.warehouses.map(w => w.name).join(', '));

                    // hidden field এ IDs রাখো
                    let warehouseIds = data.warehouses.map(w => w.id).join(',');
                    $('#warehouse_id').val(warehouseIds);
                } else {
                    $('#warehouse_name').val('Not Assigned');
                    $('#warehouse_id').val('');
                }

                onChangeCalculateTotalAmount();
                $('#productQuantity1').val('').focus();
            }
        },
        error: function () {
            console.error("Error fetching product details");
        }
    });
}

    // Event handler for when the product selection changes
    $('#changeProduct').on('change', function() {
        let productID = $(this).val();
        if (productID) {
            fetchProductDetails(productID);
        }
    });

    // Event handler for changing the #productQuantity, #purchase_price
    function onChangeCalculateTotalAmount() {
        let quantity = $('#productQuantity').val();
        let purchase_price = $('#purchase_price').val();

        if (quantity && purchase_price) {
            let totalAmount = quantity * purchase_price;
            totalAmount = (totalAmount).toFixed(3);
            // totalAmount = Math.round(totalAmount); // Round to nearest integer
            $('#quantityAmount').val(totalAmount);
        } else {
            $('#quantityAmount').val(0);
        }
    }
    $('#productQuantity, #purchase_price').on('keyup', onChangeCalculateTotalAmount);

    // Event handler for changing the discount percentage type
    $('#percentageType').on('change', function() {
        $('#discount').val('');
        if ($(this).val() === '2') {
            $('#percentageInputContainer').removeClass('d-none');
            $('#discount').prop('readonly', true);
        } else {
            $('#percentageInputContainer').addClass('d-none');
            $('#discount').prop('readonly', false);
        }
    });

    // Event handler for updating discount based on percentage input
    $('#percentageInput').on('keyup', function() {
        let percentageValue = $(this).val();
        let totalAmount = parseFloat($('#quantityAmount').val());
        let discountAmount = (percentageValue / 100) * totalAmount;

        $('#discount').val(discountAmount.toFixed(2));
    });

    // Trigger the addProduct function on Enter key press
    $('input').on('keypress', function(event) {
        if (event.key === "Enter") {
            $('#addProduct').click();
        }
    });

// -------------------------------- add to cart start ---------------------------------------------------------
let id = 1;

$('#addProduct').on('click', function () {
    const voucherDate = $('#voucher_date').val();
    const supplier = $('#changeSupplier').val();
    const warehouseId = $('#warehouseId').val();
    const product_id = $('#changeProduct').val();
    const product_name = $('#product_name').val();
    const purchase_unit = $('#purchase_unit').val();
    const quantity = parseFloat($('#productQuantity').val()) || 0;
    const purchase_price = parseFloat($('#purchase_price').val()) || 0;
    const discount = parseFloat($('#discount').val()) || 0;
    const totalAmount = parseFloat($('#netTotalAmount').val()) || 0;

    const batch_no = $('#includeBatchExpiry').is(':checked') ? ($('#batch_no').val() || '').trim() : '';
    const expiry_date = $('#includeBatchExpiry').is(':checked') ? ($('#expiry_date').val() || '').trim() : '';

    if (!voucherDate || !supplier || !warehouseId || !product_id || quantity <= 0) {
        Swal.fire({ icon: 'error', title: 'Missing Info', text: 'Please check all required fields.' });
        return;
    }

    // ✅ Full unique key for backend storage
    const comboKey = `${product_id}_${warehouseId}_${batch_no}_${expiry_date}`;

    // ✅ UI-level key (merge display if same product & warehouse)
    const uiKey = comboKey; // one visible line per product + warehouse + batch + expiry

    // --- 1️⃣ Add to hidden rows for DB ---
    let existsHidden = false;
    $('#hidden_rows tr').each(function () {
        if ($(this).data('combo') === comboKey) {
            existsHidden = true;
            return false;
        }
    });

    if (existsHidden) {
        Swal.fire({
            icon: 'warning',
            title: 'Duplicate Entry',
            text: 'This exact product + batch + expiry already exists.'
        });
        return;
    }

    $('#hidden_rows').append(`
        <tr data-combo="${comboKey}">
            <td><input type="hidden" name="table_product_id[]" value="${product_id}"></td>
            <td><input type="hidden" name="table_warehouse_id[]" value="${warehouseId}"></td>
            <td><input type="hidden" name="table_batch_no[]" value="${batch_no}"></td>
            <td><input type="hidden" name="table_expiry_date[]" value="${expiry_date}"></td>
            <td><input type="hidden" name="table_product_quantity[]" value="${quantity}"></td>
            <td><input type="hidden" name="table_product_price[]" value="${purchase_price}"></td>
            <td><input type="hidden" name="table_product_discount[]" value="${discount}"></td>
            <td><input type="hidden" name="table_product_cart_amount[]" value="${(quantity * purchase_price - discount).toFixed(2)}"></td>
        </tr>
    `);

    // --- 2️⃣ Update visible table (merge if same product & warehouse) ---
    let existingRow = $(`#product_add tr[data-ui="${uiKey}"]`);
    const cartAmount = (quantity * purchase_price - discount);

    if (existingRow.length) {
        // Merge into existing
        let prevQty = parseFloat(existingRow.find('.col-qty').text());
        let prevTotal = parseFloat(existingRow.find('.col-total').text());

        let newQty = prevQty + quantity;
        let newTotal = prevTotal + cartAmount;

        existingRow.find('.col-qty').text(newQty.toFixed(2));
        existingRow.find('.col-total').text(newTotal.toFixed(2));
    } else {
        // Add new row
        $('#product_add').append(`
            <tr class="visible_row" data-ui="${uiKey}">
                <td class="text-center">${id}</td>
                <td class="text-center">${warehouseId}</td>
                <td class="text-center">${product_id}</td>
                <td class="text-center">${batch_no}</td>
                <td class="text-center">${expiry_date}</td>
                <td>${product_name}</td>
                <td class="text-center">${purchase_unit}</td>
                <td class="text-end col-qty">${quantity}</td>
                <td class="text-end">${purchase_price}</td>
                <td class="text-end">${discount}</td>
                <td class="text-end col-total">${cartAmount.toFixed(2)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger removeRow">X</button>
                </td>
            </tr>
        `);
        id++;
    }

    // --- 3️⃣ Update totals ---
    const finalAmount = totalAmount + cartAmount;
    $('#netTotalAmount').val(finalAmount.toFixed(2));
    calculateVAT(); // keep VAT and invoice discount in net payable

    resetFields();
});

// ✅ Reset input fields
function resetFields() {
    $('#changeProduct').val(null).trigger('change').select2('open');
    $('#product_code').val('');
    $('#product_name').val('');
    $('#purchase_unit').val('');
    $('#purchase_price').val('');
    $('#present_stock').val('');
    $('#productQuantity').val('');
    $('#quantityAmount').val('');
    $('#discount').val('');
    $('#percentageInput').val('');
    $('#percentageType').val('1');
    $('#percentageInputContainer').addClass('d-none');
    $('#discount').prop('readonly', false);
    $('#batch_no').val('');
    $('#expiry_date').val('');
}

// ✅ Remove row (both visible + hidden)
$(document).on('click', '.removeRow', function () {
    const uiKey = $(this).closest('tr').data('ui');
    $(this).closest('tr').remove();

    // Remove all hidden rows for that product + warehouse
    $('#hidden_rows tr').each(function () {
        const combo = $(this).data('combo');
        if (combo === uiKey) {
            $(this).remove();
        }
    });

    // recalculate totals from the lines that are left
    let total = 0;
    $('#hidden_rows input[name="table_product_cart_amount[]"]').each(function () {
        total += parseFloat($(this).val()) || 0;
    });
    $('#netTotalAmount').val(total.toFixed(2));
    calculateVAT();
});
// -------------------------------- add to cart end ---------------------------------------------------------


    // Event handler for changing the supplier and updating supplier details
    $('#changeSupplier').on('change', function() {
        var acName = $(this).val();
        if (acName) {
            var url = '{{ route('supplierDetails', ['ac_name' => ':ac_name']) }}'.replace(':ac_name', acName);
            console.log(url);
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    if (data) {
                        console.log('supplierDetails', data);
                        $('.supplierInfo').removeClass('d-none');

                        $('#jsdataerror').text('');
                        $('#supplierAdd').text('Total Debit: ' + data.total_debits);
                        $('#supplierAdd2').text('Total Credit: ' + data.total_credits);
                        $('#supplierAdd3').text('Net Balance: ' + data.net_balance);
                        $('#supplierAdd4').text('Mobile: ' + data.account_mobile);
                        $('#supplierAdd5').text('Address: ' + data.account_address);
                    } else {
                        $('#jsdataerror').text('Not Found');
                    }
                },
                error: function() {
                    $('#jsdataerror').text('Error fetching data');
                }
            });
        } else {
            $('#jsdataerror').text('Not Found');
        }
    });

    // Event handler for updating the return amount based on the given amount
    $('#givenAmount').on('keyup', function() {
        var quantity = $('#givenAmount').val();
        var netPayable = $('#netPayable').val();
        var givenAmount = $('#givenAmount').val();
        let returnAmount = (netPayable - givenAmount).toFixed(2);
        if (returnAmount >= 0) {
            $('#dueOrReturn').text('Due');
        } else {
            $('#dueOrReturn').text('Return');
        }
        $('#returnAmount').val(returnAmount);
    });

    // paymentType on click sorting 
    $('.paymentType').on('click', function() {
        var paymentType = $(this).data('value');
        var acListData;
        let url;
        // Show the appropriate element based on the selected option
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020002);
        }
        // console.log(url);
        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(response) {
                acListData = response.acList;
                // console.log(acListData);
                // Populate options in changeAccountsName select
                $('#changeAccountsName').empty();

                $('#changeAccountsName').append(
                    '<option value="" selected>Select Account Name</option>');
                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $('#changeAccountsName').append(
                            `<option value="${id}">${accountName}</option>`);
                    });
                } else {
                    $('#jsdataerror').text('Account names not found or empty.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
                $('#jsdataerror').text('Error fetching account names.');
            }
        });

    })

    // Event handler for when the chequeType = Cheque BankInfo Show
    $('#chequeType').on('change', function() {
        let chequeType = $(this).val();
        if (chequeType == 'Cheque') {
            $('#bankInfo').removeClass('d-none'); // Correct way to remove the 'd-none' class
        } else {
            $('#bankInfo').addClass('d-none');
        }
    });

    // purchase success after pdf open 
    var sessionInvoice = {!! json_encode(session('invoice')) !!};
    if (sessionInvoice) {
        window.open("{{ route('purchase_invoice_details_Pdf', '') }}/" + sessionInvoice, '_blank');
    }
</script>
<script>
    // Checkbox toggle functionality
    $('#includeBatchExpiry').on('change', function () {
        if ($(this).is(':checked')) {
            $('#batchNoField').removeClass('d-none');
            $('#expiryDateField').removeClass('d-none');
        } else {
            $('#batchNoField').addClass('d-none');
            $('#expiryDateField').addClass('d-none');
        }
    });
</script>

<script>
    // Products are searched on the server (40k+ items) instead of being rendered into the page.
    document.addEventListener('DOMContentLoaded', function () {
        $('#changeProduct').select2({
            width: '100%',
            minimumInputLength: 0,
            placeholder: 'Search product by name, generic or code',
            allowClear: false,
            ajax: {
                url: "{{ route('products.search') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term || '', page: params.page || 1, purchaseable: 1 };
                },
                processResults: function (data) {
                    return { results: data.results, pagination: data.pagination };
                }
            }
        });
    });
</script>
