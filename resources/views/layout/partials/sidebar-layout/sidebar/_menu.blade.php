<style>
/* sidebar only: unscoped rules here also painted dropdown menus white-on-white */
.app-sidebar .menu-link i,
.app-sidebar .menu-link .menu-title,
.app-sidebar .menu-link .menu-arrow {
    color: white !important;
}

.app-sidebar .menu-link {
    color: white !important;
}

.app-sidebar .menu-bullet .bullet-dot {
    background-color: white !important;
}

/* NRB Blue Metronic-style menu */
.app-sidebar .menu-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.75rem 1rem;
    border-radius: 0.65rem;
    font-weight: 500;
    color: #1d1d1d;
    transition: all 0.25s ease;
    /* background-color: var(--ph-primary); */
    /* background: linear-gradient(90deg, var(--ph-primary-dark) 0%, #2b5fd3 100%); */
}

/* Hover state */
.app-sidebar .menu-link:hover {
    background-color: var(--ph-primary);
    /* light blue hover background */
    color: #d4ece8;
    /* NRB primary blue */
}

/* Active state */
.app-sidebar .menu-link.active {
    background-color: var(--ph-primary) !important;
    color: #ffffff !important;
    /* white text for contrast */
    box-shadow: 0 4px 12px rgba(14, 143, 126, 0.35);
    /* optional shadow with same tone */
}


/* Icon style */
.app-sidebar .menu-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.65rem;
    background-color: #f2f3f8;
    transition: all 0.25s ease;
    font-size: 1.3rem;
    color: var(--ph-primary-dark);
}

/* Hover and active icon color */
.app-sidebar .menu-link:hover .menu-icon {
    background-color: #d4ece8;
    color: #000000;
}

.app-sidebar .menu-link.active .menu-icon {
    background-color: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.app-sidebar .menu-title {
    font-size: 1rem;
    letter-spacing: 0.2px;
    color: #d4ece8;
}

.app-sidebar .menu-item>a {
    margin: 0.15rem 0;
}

[data-kt-app-layout="dark-sidebar"] .app-sidebar .menu>.menu-item .menu-sub .menu-item .menu-link .menu-title {
    color: #d4ece8;
}

[data-kt-app-layout="dark-sidebar"] .app-sidebar {
    background-color: #fff;
    border-right: 0;
    /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); */
    /* box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25); */

}

/* Force all sidebar menu arrows to stay white */
.app-sidebar .menu-item .menu-arrow::after {
    background-color: white !important;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
    mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
    -webkit-mask-repeat: no-repeat;
    mask-repeat: no-repeat;
    -webkit-mask-position: center;
    mask-position: center;
    transition: none !important;
    opacity: 1 !important;
}
</style>

<!--begin::sidebar menu-->
<div class="container">
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid" style="background:var(--ph-sidebar);">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5"
            data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">

            @role('employee')
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6"
                id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">

                <!--begin:Menu item-->
                <div class="menu-item menu-accordion {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }} "
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        {{-- <span class="menu-arrow"></span> --}}
                    </a>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->

                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile') }}">
                        <i class="bi bi-person-bounding-box fs-2"></i>
                        <span class="menu-title ms-4">Employee Profile</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('single_employee_all_attendance_search.*') ? 'active' : '' }}"
                        href="{{ route('single_employee_all_attendance_search') }}">
                        {{-- <i class="bi bi-window-plus fs-2"></i> --}}
                        <i class="bi bi-card-list fs-2"></i>
                        <span class="menu-title ms-4">Attendance Report</span>
                    </a>
                    <!--end:Menu link-->
                </div>



                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile_leave_entry.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile_leave_entry') }}">
                        <i class="bi bi-window-plus fs-2"></i>
                        <span class="menu-title ms-4">Employee Leave</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile_ledger.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile_ledger') }}">
                        <i class="bi bi-card-checklist fs-2"></i>
                        <span class="menu-title ms-4">Ledgers Details</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->


            </div>



            @else
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6"
                id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">

                <!--begin:Menu Dashboards -->
                <div class="menu-item menu-accordion {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        {{-- <span class="menu-arrow"></span> --}}
                    </a>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->

                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->

                @can('read user management')
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('customer_registrations.*') ? 'active' : '' }}"
                        href="{{ route('customer_registrations.index') }}">
                        <i class="bi bi-people-fill fs-2"></i>
                        <span class="menu-title ms-4">Registered Customers</span>
                    </a>
                </div>
                @endcan

                {{-- Add: General Setting item --}}
                @canany(['read company setting'])
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion {{ request()->routeIs('emp_company*', 'emp_branch*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <i class="bi bi-gear fs-2"></i>
                        <span class="menu-title ms-4"> General Setting</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            @can('read company setting')
                            <a class="menu-link {{ request()->routeIs('emp_company.*') ? 'active' : '' }}"
                                href="{{ route('emp_company.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Company Setting</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            {{-- @can('read employee branch')
                                <a class="menu-link {{ request()->routeIs('emp_branch.*') ? 'active' : '' }}"
                            href="{{ route('emp_branch.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Branch </span>
                            </a>
                            @endcan --}}
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            {{-- @can('read employee department')
                                <a class="menu-link {{ request()->routeIs('emp_department.*') ? 'active' : '' }}"
                            href="{{ route('emp_department.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title"> Department</span>
                            </a>
                            @endcan --}}
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            {{-- @can('read employee designation')
                                <a class="menu-link {{ request()->routeIs('emp_designation.*') ? 'active' : '' }}"
                            href="{{ route('emp_designation.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title"> Designation</span>
                            </a>
                            @endcan --}}
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                @endcanany
                {{-- End: General Setting item --}}

                {{-- Add: Supplier Menu item --}}
                @can('read supplier')
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion {{ request()->routeIs('suppliers*', 'supplier_ledgers*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <i class="bi bi-person-video2 fs-2"></i>
                        <span class="menu-title ms-4"> Supplier</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            @can('read supplier')
                            <a class="menu-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"
                                href="{{ route('suppliers.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Add Supplier</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            {{-- @can('read supplier ledger')
                                <a class="menu-link {{ request()->routeIs('supplier_ledgers.*') ? 'active' : '' }}"
                            href="{{ route('supplier_ledgers.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Supplier Ledgers</span>
                            </a>
                            @endcan --}}
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                @endcan
                {{-- End: Supplier Menu item --}}

                {{-- Add: Customer Menu item --}}
                @can('read customer')
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion {{ request()->routeIs('customers*', 'customer_type*', 'customer_ledgers*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <i class="bi bi-person-vcard-fill fs-2"></i>
                        <span class="menu-title ms-4">Customer</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            @can('read customer type')
                            <a class="menu-link {{ request()->routeIs('customer_type.*') ? 'active' : '' }}"
                                href="{{ route('customer_type.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Customer Type</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            @can('read customer')
                            <a class="menu-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                                href="{{ route('customers.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Add Customer</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            {{-- @can('read customer ledger')
                                <a class="menu-link {{ request()->routeIs('customer_ledgers.*') ? 'active' : '' }}"
                            href="{{ route('customer_ledgers.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Customer Ledgers</span>
                            </a>
                            @endcan --}}
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                @endcan
                {{-- End: Customer Menu item --}}

                {{-- Add: Product item --}}
                @canany(['read product'])
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs(
                            'products*',
                            'product_type*',
                            'product_fragrance*',
                            'categories.*',
                            'sub_category*',
                            'brands*',
                            'colors*',
                            'sizes*',
                            'units*',
                        )
                            ? 'here show'
                            : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <i class="bi bi-bag-check fs-2"></i>
                        <span class="menu-title ms-4"> Product</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            @can('read product')
                            <a class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                                href="{{ route('products.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Add Product</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
@if(config('pharmacy.modules.variations'))
                            @can('read product type')
                            <a class="menu-link {{ request()->routeIs('product_type.index*') ? 'active' : '' }}"
                                href="{{ route('product_type.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Product Group</span>
                            </a>
                            @endcan
@endif
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            @can('read category')
                            <a class="menu-link {{ request()->routeIs('categories.index*') ? 'active' : '' }}"
                                href="{{ route('categories.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Category</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            @can('read sub category')
                            <a class="menu-link {{ request()->routeIs('sub_category.*') ? 'active' : '' }}"
                                href="{{ route('sub_category.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Sub Category</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            @can('read brand')
                            <a class="menu-link {{ request()->routeIs('brands.*') ? 'active' : '' }}"
                                href="{{ route('brands.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Brand</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
@if(config('pharmacy.modules.variations'))
                            @can('read product fragrance')
                            <a class="menu-link {{ request()->routeIs('product_fragrance.*') ? 'active' : '' }}"
                                href="{{ route('product_fragrance.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Fragrance</span>
                            </a>
                            @endcan
@endif
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
@if(config('pharmacy.modules.variations'))
                            @can('read color')
                            <a class="menu-link {{ request()->routeIs('colors.*') ? 'active' : '' }}"
                                href="{{ route('colors.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Color</span>
                            </a>
                            @endcan
@endif
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
@if(config('pharmacy.modules.variations'))
                            @can('read size')
                            <a class="menu-link {{ request()->routeIs('sizes.*') ? 'active' : '' }}"
                                href="{{ route('sizes.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Size</span>
                            </a>
                            @endcan
@endif
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            @can('read unit')
                            <a class="menu-link {{ request()->routeIs('units.*') ? 'active' : '' }}"
                                href="{{ route('units.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Unit</span>
                            </a>
                            @endcan
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                @endcanany
                {{-- End: Product Menu item --}}

    {{-- Add: Pharmacy (expiry, batches, low stock, prescriptions) --}}
    @canany(['read stock report'])
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('pharmacy.*') ? 'here show' : '' }}">
        <span class="menu-link">
            <i class="fa-solid fa-capsules fs-3"></i>
            <span class="menu-title ms-4"> Pharmacy</span>
            <span class="menu-arrow"></span>
        </span>
        <div class="menu-sub menu-sub-accordion">
            @can('read stock report')
            <div class="menu-item">
                <a class="menu-link {{ request()->routeIs('pharmacy.dashboard') ? 'active' : '' }}" href="{{ route('pharmacy.dashboard') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Pharmacy Dashboard</span>
                </a>
            </div>
            @endcan
            @can('read stock report')
            <div class="menu-item">
                <a class="menu-link {{ request()->routeIs('pharmacy.expiry') ? 'active' : '' }}" href="{{ route('pharmacy.expiry') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Expiry & Batch Stock</span>
                </a>
            </div>
            @endcan
            @can('write product')
            <div class="menu-item"><a class="menu-link {{ request()->routeIs('pharmacy.packs') ? 'active' : '' }}" href="{{ route('pharmacy.packs') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Pack Size &amp; MRP</span></a></div>
            @endcan
            @can('read stock report')
            <div class="menu-item"><a class="menu-link {{ request()->routeIs('pharmacy.invoice_history') ? 'active' : '' }}" href="{{ route('pharmacy.invoice_history') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Invoice History</span></a></div>
            @endcan
            @can('read stock report')
            <div class="menu-item"><a class="menu-link {{ request()->routeIs('pharmacy.day_closing') ? 'active' : '' }}" href="{{ route('pharmacy.day_closing') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Day Closing</span></a></div>
            @endcan
            @can('read stock report')
            <div class="menu-item">
                <a class="menu-link {{ request()->routeIs('pharmacy.low_stock') ? 'active' : '' }}" href="{{ route('pharmacy.low_stock') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Low Stock / Reorder</span>
                </a>
            </div>
            @endcan
            @can('read stock report')
            @can('create product')
            <div class="menu-item"><a class="menu-link {{ request()->routeIs('rack.*') ? 'active' : '' }}" href="{{ route('rack.index') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Rack</span></a></div>
            @endcan
            @can('create product')
            <div class="menu-item"><a class="menu-link {{ request()->routeIs('shelf.*') ? 'active' : '' }}" href="{{ route('shelf.index') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Shelf</span></a></div>
            @endcan
            <div class="menu-item">
                <a class="menu-link {{ request()->routeIs('pharmacy.prescriptions') ? 'active' : '' }}" href="{{ route('pharmacy.prescriptions') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Prescription Register</span>
                </a>
            </div>
            @endcan
        </div>
    </div>
    @endcanany
    {{-- End: Pharmacy --}}


                {{-- Add: Product item --}}
                {{-- @canany(['read requisition'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs(
                            'products*',
                        )
                            ? 'here show'
                            : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <i class="bi bi-journal-text fs-2"></i>

                    <span class="menu-title ms-4"> Requisition</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    <div class="menu-item">

                        <!--begin:Menu link-->
                        @can('read product requisition')
                        <a class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                            href="{{ route('product_requisition.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Product Requisition</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->



                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            @endcanany--}}
            {{-- End: Product Menu item --}}

            {{-- Add: Product purchase item --}}
            @canany(['read purchase', 'read purchase report'])
            <div data-kt-menu-trigger="click"
                class="menu-item menu-accordion {{ request()->routeIs('purchase*', 'purchase_invoice_return_list', 'purchase_invoice_edit', 'purchase_invoice_list*', 'supplier_wise_purchase_list*') ? 'here show' : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <i class="bi bi-box fs-2"></i>

                    <span class="menu-title ms-4"> Purchase</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        @can('read purchase')
                        <a class="menu-link {{ request()->routeIs('purchase.*') ? 'active' : '' }}"
                            href="{{ route('purchase.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Product Purchase</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->

                        <!--begin:Menu link-->
                        @can('read purchase report')
                        <a class="menu-link {{ request()->routeIs('purchase_invoice_return_list*') ? 'active' : '' }}"
                            href="{{ route('purchase_invoice_return_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Purchase Return Report</span>
                        </a>
                        @endcan
                        @can('read purchase report')
                        <a class="menu-link {{ request()->routeIs('purchase_invoice_list*', 'purchase_invoice_edit*', 'purchase_invoice_details*') ? 'active' : '' }}"
                            href="{{ route('purchase_invoice_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Invoice Wise Purchase Report</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->

                        <!--begin:Menu link-->
                        @can('read purchase report')
                        <a class="menu-link {{ request()->routeIs('supplier_wise_purchase_list*') ? 'active' : '' }}"
                            href="{{ route('supplier_wise_purchase_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Supplier Wise Purchase Register Report</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            @endcanany
            {{-- End: Product purchase Menu item --}}

            {{-- Add: Product sales item --}}
            @canany(['read sales', 'read sales report', 'sales report datewise', 'item wise profit'])
            <div data-kt-menu-trigger="click"
                class="menu-item menu-accordion {{ request()->routeIs('sales*', 'sales_invoice_return_list', 'sales_invoice_return_details', 'sales_invoice_edit', 'item_wise_profit_list', 'invoice_wise_profit_list', 'item_wise_sales_list', 'sales_invoice_list*', 'customer_wise_sales_list*') ? 'here show' : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <i class="bi bi-cart fs-2"></i>

                    <span class="menu-title ms-4"> Sales</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    <div class="menu-item">

                        <!--begin:Menu link-->
                        @can('read sales')
                        <a class="menu-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"
                            href="{{ route('sales.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Product Sales</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        @can('read sales report')
                        <a class="menu-link {{ request()->routeIs('sales_invoice_list*', 'sales_invoice_edit*', 'sales_invoice_details*') ? 'active' : '' }}"
                            href="{{ route('sales_invoice_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Invoice Wise Sales Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        @can('read sales report')
                        <a class="menu-link {{ request()->routeIs('sales_challan_list*', 'sales_challan_details*') ? 'active' : '' }}"
                            href="{{ route('sales_challan_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Challan Wise Sales Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->

                        <!--begin:Menu link-->
                        @can('read sales report')
                        <a class="menu-link {{ request()->routeIs('sales_invoice_return_list*', 'sales_invoice_return_details*') ? 'active' : '' }}"
                            href="{{ route('sales_invoice_return_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Invoice Wise Sales Return Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->

                        <!--begin:Menu link-->
                        @can('read sales report datewise')
                        <a class="menu-link {{ request()->routeIs('customer_wise_sales_list*') ? 'active' : '' }}"
                            href="{{ route('customer_wise_sales_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Customer Wise Sales Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->

                        <!--begin:Menu link-->
                        {{-- @can('read sales report datewise')
                                    <a class="menu-link {{ request()->routeIs('item_wise_sales_list*') ? 'active' : '' }}"
                        href="{{ route('item_wise_sales_list') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Item Wise Sales Reports</span>
                        </a>
                        @endcan --}}
                        @can('read sales details report')
                        <a class="menu-link {{ request()->routeIs('read sales details report*') ? 'active' : '' }}"
                            href="{{ route('report.sales.details') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Sales Details Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        @can('read item wise profit')
                        <a class="menu-link {{ request()->routeIs('item_wise_profit_list*') ? 'active' : '' }}"
                            href="{{ route('item_wise_profit_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Item Wise Profit Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        @can('read invoice wise profit')
                        <a class="menu-link {{ request()->routeIs('invoice_wise_profit_list*') ? 'active' : '' }}"
                            href="{{ route('invoice_wise_profit_list') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Invoice Wise Profit Reports</span>
                        </a>
                        @endcan
                        <!--end:Menu link-->
                        @can('read customer wise profit')
                        <a class="menu-link {{ request()->routeIs('report.customer-item-profit*') ? 'active' : '' }}"
                            href="{{ route('report.customer-item-profit') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Item & Customer Wise Profit Reports</span>
                        </a>
                        @endcan

                    </div>
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            @endcanany
            {{-- End: Product sales Menu item --}}

            {{-- Add: Service --}}
@if(config('pharmacy.modules.service'))
            @canany(['read product service', 'write product service', 'create product service', 'read pending product
            service', 'read complete product service'])
            <div data-kt-menu-trigger="click"
                class="menu-item menu-accordion {{ request()->routeIs('product_services*', 'pending_product_services*', 'complete_product_services*', 'service_invoice*') ? 'here show' : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <i class="bi bi-gear fs-2"></i>
                    <span class="menu-title ms-4"> Service</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        @can('read product service')
                        <a class="menu-link {{ request()->routeIs('product_services') ? 'active' : '' }}"
                            href="{{ route('product_services') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Product Services</span>
                        </a>
                        @endcan
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        @can('read pending product service')
                        <a class="menu-link {{ request()->routeIs('pending_product_services*') ? 'active' : '' }}"
                            href="{{ route('pending_product_services') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Pending Product Services</span>
                        </a>
                        @endcan
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        @can('read complete product service')
                        <a class="menu-link {{ request()->routeIs('complete_product_services*') ? 'active' : '' }}"
                            href="{{ route('complete_product_services') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Complete Product Services</span>
                        </a>
                        @endcan
                    </div>
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            @endcanany
@endif
            {{-- End: Service --}}

            {{-- Add: Service --}}
            {{-- @canany(['read company setting'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('product_services*','pending_product_services*' ) ? 'here show' : '' }}">
            <!--begin:Menu link-->
            <span class="menu-link">
                <i class="bi bi-gear fs-2"></i>
                <span class="menu-title ms-4"> Service</span>
                <span class="menu-arrow"></span>
            </span>
            <!--end:Menu link-->
            <!--begin:Menu sub-->
            <div class="menu-sub menu-sub-accordion">
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    @can('read company setting')
                    <a class="menu-link {{ request()->routeIs('product_services*') ? 'active' : '' }}"
                        href="{{ route('product_services') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Product Services</span>
                    </a>
                    @endcan
                </div>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    @can('read company setting')
                    <a class="menu-link {{ request()->routeIs('pending_product_services*') ? 'active' : '' }}"
                        href="{{ route('pending_product_services') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Pending Product Services</span>
                    </a>
                    @endcan
                </div>
                <!--end:Menu item-->
            </div>
            <!--end:Menu sub-->
        </div>
        @endcanany --}}
        {{-- End: Service --}}

        {{-- Add: Order Menu item --}}
        {{-- @canany(['read order'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('order*') ? 'here show' : '' }}">
        <!--begin:Menu link-->
        <span class="menu-link">
            <span class="menu-icon"><span class="svg-icon svg-icon-success svg-icon-1">
                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.3"
                            d="M8.9 21L7.19999 22.6999C6.79999 23.0999 6.2 23.0999 5.8 22.6999L4.1 21H8.9ZM4 16.0999L2.3 17.8C1.9 18.2 1.9 18.7999 2.3 19.1999L4 20.9V16.0999ZM19.3 9.1999L15.8 5.6999C15.4 5.2999 14.8 5.2999 14.4 5.6999L9 11.0999V21L19.3 10.6999C19.7 10.2999 19.7 9.5999 19.3 9.1999Z"
                            fill="currentColor" />
                        <path
                            d="M21 15V20C21 20.6 20.6 21 20 21H11.8L18.8 14H20C20.6 14 21 14.4 21 15ZM10 21V4C10 3.4 9.6 3 9 3H4C3.4 3 3 3.4 3 4V21C3 21.6 3.4 22 4 22H9C9.6 22 10 21.6 10 21ZM7.5 18.5C7.5 19.1 7.1 19.5 6.5 19.5C5.9 19.5 5.5 19.1 5.5 18.5C5.5 17.9 5.9 17.5 6.5 17.5C7.1 17.5 7.5 17.9 7.5 18.5Z"
                            fill="currentColor" />
                    </svg>
                </span></span>
            <span class="menu-title"> Order</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->

                <a class="menu-link {{ request()->routeIs('order.*', 'orderEdit', 'orderView') ? 'active' : '' }}"
                    href="{{ route('order.index') }}">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Product Order</span>
                </a>

                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->

                <a class="menu-link {{ request()->routeIs('orderSummary') ? 'active' : '' }}"
                    href="{{ route('orderSummary') }}">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Order Summary Report</span>
                </a>

                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->
    </div>
    @endcanany --}}
    {{-- End: Order Menu item --}}

    {{-- Add: Damage Product Entry --}}

    <div data-kt-menu-trigger="click"
        class="menu-item menu-accordion {{ request()->routeIs('damage*') ? 'here show' : '' }}">
        <!--begin:Menu link-->
        <span class="menu-link">
            <span class=""><span class="svg-icon svg-icon-success svg-icon-1">
                    <i class="bi bi-x-circle fs-2"></i>
                </span></span>
            <span class="menu-title">
                Damage/Wastage</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->

                <a class="menu-link {{ request()->routeIs('damage.*') ? 'active' : '' }}"
                    href="{{ route('damage.index') }}">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Damage/Wastage Product Entry</span>
                </a>

                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->

    </div>

    {{-- End: Damage Product Entry --}}

    {{-- Add: Product Stock item --}}
    @canany(['read stock report'])
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs(
                            'stock_report*',
                            'finish_good_wise_stock_report*',
                            'material_wise_stock_report*',
                            'item_wise_stock_report*',
                        )
                            ? 'here show'
                            : '' }}">
        <!--begin:Menu link-->
        <span class="menu-link">
            <i class="bi bi-building fs-2"></i>

            <span class="menu-title ms-4"> Product Stock</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                {{-- @can('read stock report')
                                <a class="menu-link {{ request()->routeIs('stock_report*') ? 'active' : '' }}"
                href="{{ route('stock_report') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Today Stock Report</span>
                </a>
                @endcan --}}
                <!--end:Menu link-->
                <!--begin:Menu link-->
                @can('read stock report')
                <a class="menu-link {{ request()->routeIs('stock_report*') ? 'active' : '' }}"
                    href="{{ route('stock_report') }}">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Stock Report</span>
                </a>
                @endcan
                <!--end:Menu link-->
                <!--begin:Menu link-->
                @can('read stock report')
                <a class="menu-link {{ request()->routeIs('item_wise_stock_report*') ? 'active' : '' }}"
                    href="{{ route('item_wise_stock_report') }}">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Item Wise Stock Ledger</span>
                </a>
                @endcan
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->
    </div>
    @endcanany
    {{-- End: Product Menu item --}}

    {{-- Add: Product warehouse --}}
    {{-- @canany(['read warehouse'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('warehouse*', 'stock_transfer*', 'invoice_wise_stock_transfer_list*') ? 'here show' : '' }}">
    <!--begin:Menu link-->
    <span class="menu-link">
        <i class="bi bi-building fs-2"></i>

        <span class="menu-title ms-4"> Warehouse Management</span>
        <span class="menu-arrow"></span>
    </span>
    <!--end:Menu link-->
    <!--begin:Menu sub-->
    <div class="menu-sub menu-sub-accordion">
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            @can('read warehouse')
            <a class="menu-link {{ request()->routeIs('warehouse*') ? 'active' : '' }}"
                href="{{ route('warehouse.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Add Warehouse</span>
            </a>
            @endcan
            <!--end:Menu link-->
            <!--begin:Menu link-->
            @can('read warehouse')
            <a class="menu-link {{ request()->routeIs('stock_transfer*') ? 'active' : '' }}"
                href="{{ route('stock_transfer') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Warehouse Stock Transfer</span>
            </a>
            @endcan
            <!--end:Menu link-->
            <!--begin:Menu link-->
            @can('read warehouse')
            <a class="menu-link {{ request()->routeIs('invoice_wise_stock_transfer_list*') ? 'active' : '' }}"
                href="{{ route('invoice_wise_stock_transfer_list') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Warehouse Stock Transfer List</span>
            </a>
            @endcan
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
    </div>
    <!--end:Menu sub-->
</div>
@endcanany --}}
{{-- End: Product warehouse --}}


{{-- Add: Finance Menu item --}}
@canany(['read general ledger'])
<div data-kt-menu-trigger="click"
    class="menu-item menu-accordion {{ request()->routeIs('journal_voucher', 'cash_book_ledger', 'cash_book_ledger_search', 'bank_book_ledger', 'bank_book_ledger_search', 'total_customer_receivable_list', 'total_supplier_payable_list', 'received_voucher*', 'payment_voucher*', 'finances.index*', 'accounts.index*', 'general_ledger*', 'summary_report', 'summary_report_full') ? 'here show' : '' }}">
    <!--begin:Menu link-->
    <span class="menu-link">
        <i class="bi bi-currency-exchange fs-2"></i>


        <span class="menu-title ms-4">Accounts</span>
        <span class="menu-arrow"></span>
    </span>
    <!--end:Menu link-->
    <!--begin:Menu sub-->
    <div class="menu-sub menu-sub-accordion">
        <!--begin:Menu item-->
        <div class="menu-item">

            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('finances.index*') ? 'active' : '' }}"
                href="{{ route('finances.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Add Group</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('accounts.index*') ? 'active' : '' }}"
                href="{{ route('accounts.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Add Account</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('general_ledger*') ? 'active' : '' }}"
                href="{{ route('general_ledger') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">General Ledger</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('cash_book_ledger*') ? 'active' : '' }}"
                href="{{ route('cash_book_ledger') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Cash Book Ledger</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('bank_book_ledger*') ? 'active' : '' }}"
                href="{{ route('bank_book_ledger') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Bank Book Ledger</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('total_customer_receivable_list*') ? 'active' : '' }}"
                href="{{ route('total_customer_receivable_list') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Total Customer Receivable List</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('total_supplier_payable_list*') ? 'active' : '' }}"
                href="{{ route('total_supplier_payable_list') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Total Supplier Payable List</span>
            </a>
            <!--end:Menu link-->

            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('journal_voucher*') ? 'active' : '' }}"
                href="{{ route('journal_voucher') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Journal Voucher</span>
            </a>
            <!--end:Menu link-->
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('received_voucher*') ? 'active' : '' }}"
                href="{{ route('received_voucher') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Received Voucher</span>
            </a>
            <!--end:Menu link-->
            <a class="menu-link {{ request()->routeIs('payment_voucher*') ? 'active' : '' }}"
                href="{{ route('payment_voucher') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Payment Voucher</span>
            </a>
            <!--end:Menu link-->

            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('summary_report') ? 'active' : '' }}"
                href="{{ route('summary_report') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Summary Report</span>
            </a>
            <!--end:Menu link-->

            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('summary_report_full') ? 'active' : '' }}"
                href="{{ route('summary_report_full') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Summary Report Full</span>
            </a>
            <!--end:Menu link-->

            <a class="menu-link {{ request()->routeIs('report.income-expense-detail') ? 'active' : '' }}"
                href="{{ route('report.income-expense-detail') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Income & Expense</span>
            </a>
        </div>
        <!--end:Menu item-->
    </div>
    <!--end:Menu sub-->
</div>
@endcanany
{{-- End: Finance Menu item --}}

{{-- Add: Employee Menu item --}}
@if(config('pharmacy.modules.hr'))
@canany(['read employee', 'read employee ledger'])
<div data-kt-menu-trigger="click"
    class="menu-item menu-accordion {{ request()->routeIs('employee_type*', 'employees*', 'employee_ledger*') ? 'here show' : '' }}">
    <!--begin:Menu link-->
    <span class="menu-link">
        <i class="bi bi-people fs-2"></i>
        <span class="menu-title ms-4"> Employee</span>
        <span class="menu-arrow"></span>
    </span>
    <!--end:Menu link-->
    <!--begin:Menu sub-->
    <div class="menu-sub menu-sub-accordion">
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            @can('read employee')
            <a class="menu-link {{ request()->routeIs('employee_type.*') ? 'active' : '' }}"
                href="{{ route('employee_type.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Emp Master Setting</span>
            </a>
            @endcan
        </div>
        <!--end:Menu link-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            @can('read employee')
            <a class="menu-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                href="{{ route('employees.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Add Employee</span>
            </a>
            @endcan
        </div>
        <!--end:Menu link-->
        <!--begin:Menu link-->
        <div class="menu-item">
            @can('read employee ledger')
            <a class="menu-link {{ request()->routeIs('employee_ledger.*') ? 'active' : '' }}"
                href="{{ route('employee_ledger.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Employee Ledgers</span>
            </a>
            @endcan
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
    </div>
    <!--end:Menu sub-->
</div>
@endcanany
@endif
{{-- End: Employee Menu item --}}




<!--begin:Menu item-->
<div class="menu-item pt-5">
    <!--begin:Menu content-->
    <div class="menu-content">
        <span class="fw-bold text-uppercase fs-7 text-white">Apps</span>
    </div>
    <!--end:Menu content-->
</div>
<!--end:Menu item-->

@can('write user management')
<!--begin:Menu item-->
<div data-kt-menu-trigger="click"
    class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
    <!--begin:Menu link-->
    <span class="menu-link">
        <i class="bi bi-person-fill-gear fs-2"></i>
        <span class="menu-title ms-4">User Management</span>
        <span class="menu-arrow"></span>
    </span>
    <!--end:Menu link-->
    <!--begin:Menu sub-->
    <div class="menu-sub menu-sub-accordion">
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}"
                href="{{ route('user-management.users.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Users</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}"
                href="{{ route('user-management.roles.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Roles</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}"
                href="{{ route('user-management.permissions.index') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Permissions</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
    </div>
    <!--end:Menu sub-->
</div>
<!--end:Menu item-->
@endcan
<!--end:Menu item-->

{{-- Add: DB Backup Menu item --}}
{{-- Database Backup menu hidden. Remove this comment to show it again.
@can('write dbbackup')
<div class="menu-item menu-accordion {{ request()->routeIs('our_backup_database.*') ? 'here show' : '' }}">
    <!--begin:Menu link-->
    <a class="menu-link {{ request()->routeIs('our_backup_database') ? 'active' : '' }}"
        href="{{ route('our_backup_database') }}">
        <i class="bi bi-database-check fs-2"></i>
        <span class="menu-title ms-4">Database Backup</span>
            </a>
    <!--end:Menu link-->
</div>
@endcan
--}}

{{-- <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('dbbackups.*') ? 'here show' : '' }}">
<!--begin:Menu link-->
<span class="menu-link">
    <i class="bi bi-database-check fs-2"></i>
    <span class="menu-title ms-4">Database</span>
    <span class="menu-arrow"></span>
</span>
<!--end:Menu link-->
<!--begin:Menu sub-->
<div class="menu-sub menu-sub-accordion">
    <!--begin:Menu item-->
    <div class="menu-item">
        <!--begin:Menu link-->

        <a class="menu-link {{ request()->routeIs('dbbackups.index*') ? 'active' : '' }}"
            href="{{ route('dbbackups.index') }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Database Backup</span>
        </a>

        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
</div>
<!--end:Menu sub-->
</div> --}}
{{-- End: DB Backup Menu item --}}

</div>
@endrole
<!--end::Menu-->
</div>
<!--end::Menu wrapper-->
</div>
</div>
<!--end::sidebar menu-->