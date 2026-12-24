<x-default-layout>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">

                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column my-0">
                            Edit Rack
                        </h1>
                    </div>
                    <!--end::Page title-->

                </div>
            </div>
            <!--end::Toolbar-->

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container">

                    <form method="POST" action="{{ route('rack.update', $rack->id) }}"
                          class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework">

                        @csrf
                        @method('PUT')

                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px me-lg-10">

                            <!--begin::Status Card-->
                            <div class="card card-flush">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h4>Status</h4>
                                    </div>
                                    <div class="card-toolbar">
                                        <div class="rounded-circle bg-success w-15px h-15px"></div>
                                    </div>
                                </div>

                                <div class="card-body pt-0 pb-5">
                                    <select class="form-select form-select-sm" name="status" required>
                                        <option value="1" {{ $rack->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $rack->status == 0 ? 'selected' : '' }}>Disable</option>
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

                                    <div class="fv-row mb-3">
                                        <label class="required form-label">Rack Name</label>
                                        <input type="text" name="name"
                                               class="form-control form-control-sm"
                                               value="{{ $rack->name }}" required>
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
                                    Update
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
