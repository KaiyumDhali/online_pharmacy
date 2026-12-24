<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Low Stock / Reorder List</h1>
            <a href="{{ route('pharmacy.dashboard') }}" class="btn btn-sm btn-light-primary">Pharmacy Dashboard</a>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <a href="{{ route('pharmacy.low_stock_export') }}" class="btn btn-sm btn-primary m-3">Download purchase order (CSV)</a>
                    <div class="card-title">
                        <input type="text" id="pharmacy_search" autocomplete="off"
                            class="form-control form-control-solid w-300px p-2" placeholder="Search..." />
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-3">

                    </div>
                </div>
                <div class="card-body pt-0">
                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-3" id="pharmacy_table">
                        <thead class="bg-gray-200">
                            <tr class="text-start fw-bold fs-7 text-uppercase gs-0">
                                <th>Product</th>
                                <th>Generic</th>
                                <th>Code</th>
                                <th>Manufacturer</th>
                                <th>Unit</th>
                                <th>Alert level</th>
                                <th>In stock</th>
                                <th>Suggested order qty</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var table = $('#pharmacy_table').DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 25,
            lengthMenu: [25, 50, 100],
            dom: 'rtip',
            order: [[6, 'asc']],
            ajax: {
                url: "{{ route('pharmacy.low_stock_data') }}",
                data: function (d) {  }
            },
            columns: [
                {data: 'product_name', name: 'products.product_name'},
                {data: 'generic_name', name: 'products.generic_name', defaultContent: ''},
                {data: 'product_code', name: 'products.product_code'},
                {data: 'manufacturer', name: 'products.manufacturer', defaultContent: ''},
                {data: 'unit_name', name: 'product_units.unit_name', defaultContent: ''},
                {data: 'minimum_alert_quantity', name: 'products.minimum_alert_quantity', className: 'text-end'},
                {data: 'qty', name: 'qty', className: 'text-end'},
                {data: 'suggested_order_qty', name: 'suggested_order_qty', className: 'text-end'}
            ]
        });
        var timer;
        $('#pharmacy_search').on('keyup', function () {
            clearTimeout(timer);
            var v = this.value;
            timer = setTimeout(function () { table.search(v).draw(); }, 400);
        });
        $('.pharmacy-filter').on('change', function () { table.draw(); });
    });
</script>
