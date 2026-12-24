<x-default-layout>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">

        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">

                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column my-0">
                            Update Shelf
                        </h1>
                    </div>

                </div>
            </div>
            <!--end::Toolbar-->

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">

                <div id="kt_app_content_container" class="app-container">

                    <form class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="{{ route('shelf.update', $shelf->id) }}">
                        @csrf
                        @method('PUT')

                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">

                            <!-- Status Card -->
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
                                    <select class="form-select form-select-sm" data-control="select2"
                                        name="status" required>
                                        <option value="">--Select Status--</option>
                                        <option value="1" {{ $shelf->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $shelf->status == 0 ? 'selected' : '' }}>Disable</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <!--end::Aside column-->

                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">

                            <div class="card card-flush py-4">

                                <div class="row">

                                    <!-- Select Rack -->
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-5">
                                            <div class="fv-row">
                                                <label class="required form-label">Select Rack</label>

                                                <select class="form-select form-select-sm" data-control="select2"
                                                    name="rack_id" required>
                                                    <option selected disabled>Select Rack</option>

                                                    @foreach($racks as $key => $value)
                                                        <option value="{{ $key }}"
                                                            {{ $shelf->rack_id == $key ? 'selected' : '' }}>
                                                            {{ $value }}
                                                        </option>
                                                    @endforeach

                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Shelf Name -->
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-5">
                                            <div class="fv-row">
                                                <label class="required form-label">Shelf Name</label>
                                                <input type="text" name="name" class="form-control form-control-sm"
                                                    value="{{ $shelf->name }}" placeholder="Shelf Name" required>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end">

                                <a href="{{ route('shelf.index') }}" class="btn btn-sm btn-success me-5">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-sm" style="background-color:#0E8F7E; color:white !important;">
                                    <span class="indicator-label">Update</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>

                            </div>

                        </div>
                        <!--end::Main column-->

                    </form>

                </div>
            </div>
            <!--end::Content-->

        </div>

    </div>
</x-default-layout>
