{{-- Choose (or create) the rack/shelf of the selected product; saved on the product immediately. --}}
@can('write product')
<div class="border rounded p-3 my-2" id="rs_box">
    <label class="fw-bold">Rack / Shelf <small class="text-muted">(optional)</small></label>
    <div class="d-flex gap-2">
        <select id="rs_shelf" class="form-select form-select-sm" disabled><option value="">Select a product first</option></select>
        <button type="button" class="btn btn-sm btn-light-primary text-nowrap" id="rs_toggle">+ New</button>
    </div>
    <div class="d-none gap-2 mt-2" id="rs_new">
        <input id="rs_rack_name" class="form-control form-control-sm" placeholder="Rack name, e.g. A">
        <input id="rs_shelf_name" class="form-control form-control-sm" placeholder="Shelf name, e.g. 2">
        <button type="button" class="btn btn-sm btn-primary" id="rs_create">Add</button>
    </div>
    <small id="rs_msg"></small>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var url = "{{ route('pharmacy.rack_shelf') }}", token = "{{ csrf_token() }}";
        var product = function () { return $('#changeProduct').val(); };
        function fill(res) {
            var s = $('#rs_shelf').empty().append(new Option('-- No shelf --', ''));
            res.shelves.forEach(function (x) { s.append(new Option(x.label, x.id)); });
            s.val(res.selected || '').prop('disabled', !product());
        }
        function save(data, msg) {
            data._token = token;
            data.product_id = product();
            $.post(url, data)
                .done(function (res) { fill(res); $('#rs_msg').attr('class', 'text-success').text(msg); })
                .fail(function (x) { $('#rs_msg').attr('class', 'text-danger').text((x.responseJSON && x.responseJSON.message) || 'Could not save'); });
        }
        $('#changeProduct').on('change', function () {
            $('#rs_msg').text('');
            if (product()) $.get(url, {product_id: product()}, fill);
        });
        $('#rs_shelf').on('change', function () { save({shelf_id: this.value}, 'Saved'); });
        $('#rs_toggle').on('click', function () { $('#rs_new').toggleClass('d-none d-flex'); });
        $('#rs_create').on('click', function () {
            save({rack_name: $('#rs_rack_name').val(), shelf_name: $('#rs_shelf_name').val()}, 'Rack/shelf added');
        });
    });
</script>
@endcan
