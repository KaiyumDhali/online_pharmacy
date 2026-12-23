<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Expiry &amp; Batch Stock</h1>
            <a href="{{ route('pharmacy.dashboard') }}" class="btn btn-sm btn-light-primary">Pharmacy Dashboard</a>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="card-title">
                        <input type="text" id="pharmacy_search" autocomplete="off"
                            class="form-control form-control-solid w-300px p-2" placeholder="Search..." />
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-3">
                        <select id="f_range" class="form-select form-select-sm form-select-solid w-200px pharmacy-filter">
                            <option value="expired">Already expired</option>
                            <option value="30">Expiring in 30 days</option>
                            <option value="60">Expiring in 60 days</option>
                            <option value="90" selected>Expiring in 90 days</option>
                            <option value="180">Expiring in 180 days</option>
                            <option value="all">All batches</option>
                        </select>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-3" id="pharmacy_table">
                        <thead class="bg-gray-200">
                            <tr class="text-start fw-bold fs-7 text-uppercase gs-0">
                                <th>Product</th>
                                <th>Generic</th>
                                <th>Code</th>
                                <th>Batch</th>
                                <th>Expiry</th>
                                <th>Days left</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Value (cost)</th>
                                <th>Rack</th>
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
            order: [[4, 'asc']],
            ajax: {
                url: "{{ route('pharmacy.expiry_data') }}",
                data: function (d) { d.range = $('#f_range').val(); }
            },
            columns: [
                {data: 'product_name', name: 'products.product_name'},
                {data: 'generic_name', name: 'products.generic_name', defaultContent: ''},
                {data: 'product_code', name: 'products.product_code'},
                {data: 'batch_no', name: 'b.batch_no', defaultContent: ''},
                {data: 'expiry_date', name: 'b.expiry_date'},
                {data: 'days_left', name: 'days_left'},
                {data: 'remaining', name: 'b.remaining', className: 'text-end'},
                {data: 'unit_name', name: 'product_units.unit_name', defaultContent: ''},
                {data: 'stock_value', name: 'stock_value', className: 'text-end'},
                {data: 'rack_location', name: 'products.rack_location', defaultContent: ''}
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
