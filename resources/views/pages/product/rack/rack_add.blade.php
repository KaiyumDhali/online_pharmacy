<x-default-layout>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">

        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">

                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Add Rack
                        </h1>
                    </div>
                    <!--end::Page title-->

                </div>
            </div>
            <!--end::Toolbar-->

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container">

                    <form id="kt_ecommerce_add_rack_form"
                        class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="{{ route('rack.store') }}">

                        @csrf

                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px me-lg-10">

                            <!--begin::Status Card-->
                            <div class="card card-flush">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h4>Status</h4>
                                    </div>
                                    <div class="card-toolbar">
                                        <div class="rounded-circle bg-success w-15px h-15px"
                                            id="kt_ecommerce_add_category_status">
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body pt-0 pb-5">
                                    <select class="form-select form-select-sm" name="status" required>
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>
                            </div>
                            <!--end::Status Card-->

                        </div>
                        <!--end::Aside column-->

                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">

                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <div class="card-body pt-0 pb-5">

                                    <div class="row">

                                        <!-- Rack Name -->
                                        <div class="col-md-12 mb-3 fv-plugins-icon-container">
                                            <label class="required form-label">Rack Name</label>
                                            <input type="text" name="name" class="form-control form-control-sm"
                                                placeholder="Rack Name" required>
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                            <!--end::General options-->

                            <!--begin::Buttons-->
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('rack.index') }}" class="btn btn-sm btn-danger me-5">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-sm"
                                    style="background-color:#0E8F7E; color:white !important;">
                                    <span class="indicator-label">Save</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                            <!--end::Buttons-->

                        </div>
                        <!--end::Main column-->

                    </form>

                </div>
            </div>
            <!--end::Content-->

        </div>

    </div>
</x-default-layout>
