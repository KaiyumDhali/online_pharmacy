{{-- Shows the rack/shelf of the selected product and of every product in the cart. --}}
<div id="loc_info" class="alert alert-primary py-2 px-3 my-2 d-none"></div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var url = "{{ route('pharmacy.locations') }}", cache = {};
        function withLocation(id, done) {
            if (id in cache) return done(cache[id]);
            $.get(url, {id: id}).done(function (r) { cache[id] = r.location || 'Not set'; done(cache[id]); });
        }
        $('#changeProduct').on('change', function () {
            var id = this.value;
            $('#loc_info').addClass('d-none');
            if (id) withLocation(id, function (loc) {
                if ($('#changeProduct').val() === id) $('#loc_info').removeClass('d-none').text('Rack / Shelf: ' + loc);
            });
        });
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
