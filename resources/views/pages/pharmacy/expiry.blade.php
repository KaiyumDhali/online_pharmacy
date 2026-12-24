<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Expiry &amp; Batch Stock</h1>
            <a href="{{ route('pharmacy.expiry_history') }}" class="btn btn-sm btn-light">Out / Replace History</a>
            <a href="{{ route('pharmacy.dashboard') }}" class="btn btn-sm btn-light-primary">Pharmacy Dashboard</a>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            @can('write product')
            <form method="POST" id="batch_form" class="card card-body mb-4 d-none">
                @csrf
                <input type="hidden" name="product_id"><input type="hidden" name="batch_no"><input type="hidden" name="expiry_date">
                <h5 id="batch_title"></h5>
                <div class="d-flex flex-wrap gap-3">
                    <input type="number" step="0.01" min="0.01" name="qty" class="form-control w-150px" placeholder="Qty" required>
                    <input name="new_batch" class="form-control w-200px replace-only" placeholder="New batch no">
                    <input type="date" name="new_expiry" class="form-control w-200px replace-only">
                    <input name="remarks" class="form-control w-250px" placeholder="Remarks">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
            @endcan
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
                                <th>Action</th>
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
                {data: 'rack_location', name: 'products.rack_location', defaultContent: ''},
                {data: null, orderable: false, searchable: false, render: function () {
                    return @json(auth()->user()->can('write product'))
                        ? '<button type="button" class="btn btn-sm btn-light-danger batch-act" data-type="out">Out</button> <button type="button" class="btn btn-sm btn-light-primary batch-act" data-type="replace">Replace</button>'
                        : '';
                }}
            ]
        });
        $('#pharmacy_table').on('click', '.batch-act', function () {
            var r = table.row($(this).closest('tr')).data(), replace = $(this).data('type') === 'replace';
            var f = $('#batch_form').removeClass('d-none');
            f.attr('action', replace ? "{{ route('pharmacy.expiry_replace') }}" : "{{ route('pharmacy.expired_out') }}");
            ['product_id', 'batch_no', 'expiry_date'].forEach(function (k) { f.find('[name=' + k + ']').val(r[k]); });
            f.find('[name=qty]').val(String(r.remaining).replace(/,/g, ''));
            f.find('.replace-only').toggle(replace).prop('required', replace);
            $('#batch_title').text((replace ? 'Supplier replace: ' : 'Expired out: ') + $('<p>').html(r.product_name).text() + ' (batch ' + (r.batch_no || '-') + ')');
            f[0].scrollIntoView({behavior: 'smooth'});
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
