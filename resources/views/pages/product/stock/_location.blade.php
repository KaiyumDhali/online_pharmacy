{{-- Shows the rack/shelf of the selected product and of every product in the cart. --}}
<div id="loc_info" class="alert alert-primary py-2 px-3 my-2 d-none"></div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var url = "{{ route('pharmacy.locations') }}", cache = {};
        function withLocation(id, done) {
            if (id in cache) return done(cache[id]);
            $.get(url, {id: id}).done(function (r) { cache[id] = r.location || 'Not set'; done(cache[id]); });
        }
        // Pages with a #shelf_display field show the location there; others use the banner.
        var wanted = null;
        function show(id) {
            var box = $('#shelf_display');
            wanted = id ? String(id) : null;
            box.val('');
            $('#loc_info').addClass('d-none');
            if (!wanted) return;
            withLocation(wanted, function (loc) {
                if (wanted !== String(id)) return;
                if (box.length) box.val(loc);
                else $('#loc_info').removeClass('d-none').text('Rack / Shelf: ' + loc);
            });
        }
        $('#changeProduct').on('change', function () { show(this.value); });
        $(document).on('show-location', function (e, id) { show(id); });
        function labelRows() {
            $('#product_add input[name="table_product_id[]"]').each(function () {
                var cell = $(this).closest('td'), id = this.value;
                if (!id || cell.data('located')) return;
                cell.data('located', true);
                withLocation(id, function (loc) { cell.append($('<div class="text-primary fs-8 fw-bold">').text('Rack / Shelf: ' + loc)); });
            });
        }
        new MutationObserver(labelRows).observe(document.body, {childList: true, subtree: true});
        labelRows();
    });
</script>
