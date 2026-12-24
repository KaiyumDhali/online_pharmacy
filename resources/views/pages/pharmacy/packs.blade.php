<x-default-layout>
    <div class="card"><div class="card-body">
        <h3>Pack Size &amp; MRP</h3>
        <p class="text-muted">Stock is counted in pieces. Sales price of the product is the price of one piece.</p>
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('pharmacy.packs.save') }}" class="row g-3 align-items-end mb-6">
            @csrf
            <div class="col-md-4"><label class="form-label">Product</label><select name="product_id" id="pack_product" class="form-select" required></select></div>
            <div class="col-md-2"><label class="form-label">MRP (per piece)</label><input name="mrp" type="number" step="0.01" min="0" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Pieces per strip</label><input name="pieces_per_strip" type="number" min="1" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Strips per box</label><input name="strips_per_box" type="number" min="1" class="form-control" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
        </form>
        <table class="table table-bordered">
            <tr><th>Product</th><th>MRP</th><th>Pieces/strip</th><th>Strips/box</th></tr>
            @foreach ($rows as $r)
                <tr><td>{{ $r->product_name }}</td><td>{{ $r->mrp }}</td><td>{{ $r->pieces_per_strip }}</td><td>{{ $r->strips_per_box }}</td></tr>
            @endforeach
        </table>
        {{ $rows->links() }}
    </div></div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#pack_product').select2({ placeholder: 'Search product', ajax: {
                url: "{{ route('products.search') }}", dataType: 'json', delay: 250,
                data: function (p) { return { q: p.term || '', page: p.page || 1 }; } } });
        });
    </script>
</x-default-layout>
