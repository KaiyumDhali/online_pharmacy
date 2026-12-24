<x-default-layout>

    <style>
        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>

    <div class="col-xl-12 px-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">

            <!-- Page Title -->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column my-0">
                    Shelf List
                </h1>
            </div>



        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">

            <div class="card card-flush">

                <!-- Card Header -->
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                    <div class="card-title">
                        <!-- Search Bar -->
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <i class="bi bi-search fs-3"></i>
                            </span>

                            <input type="text" class="form-control form-control-solid w-250px ps-14 p-2"
                                placeholder="Search" />
                        </div>
                    </div>

                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">

                        <div class="w-150px">
                            <select class="form-select p-2 form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="Status">
                                <option value="all">Status</option>
                                <option value="Active">Active</option>
                                <option value="Disabled">Disabled</option>
                            </select>
                        </div>

                        <!-- Add Button -->
                        @can('create product')
                            <a href="{{ route('shelf.create') }}" class="btn btn-sm"
                                style="background-color:#0981AA; color:white !important;">
                                Add Shelf
                            </a>
                        @endcan

                    </div>

                </div>

                <!-- Card Body -->
                <div class="card-body pt-0">

                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                        <thead>
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-150px">Shelf Name</th>
                                <th class="min-w-150px">Rack Name</th>
                                <th class="min-w-100px">Status</th>

                                @can('write product')
                                    <th class="text-end min-w-100px">Actions</th>
                                @endcan
                            </tr>
                        </thead>

                        <tbody class="fw-semibold text-gray-700">
                            @foreach ($shelves as $shelf)
                                <tr>
                                    <td>{{ $shelf->name }}</td>

                                    <td>
                                        {{ $shelf->rack ? $shelf->rack->name : 'N/A' }}
                                    </td>

                                    <td>
                                        <div class="badge badge-light-{{ $shelf->status == 1 ? 'success' : 'info' }}">
                                            {{ $shelf->status == 1 ? 'Active' : 'Disabled' }}
                                        </div>
                                    </td>

                                    @can('write product')
                                        <td class="text-end">
                                            <a href="{{ route('shelf.edit', $shelf->id) }}"
                                                class="btn btn-sm hover-scale p-2"
                                                style="background-color:#0981AA; color:white !important;" title="Edit">
                                                <i class="bi bi-check2-square fs-2"></i>
                                            </a>
                                        </td>
                                    @endcan
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
    <!--end::Content-->

</x-default-layout>
