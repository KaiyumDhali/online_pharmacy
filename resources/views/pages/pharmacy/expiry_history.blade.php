<x-default-layout>
    <div class="app-container py-5">
        <h1 class="fs-3 fw-bold">Expired Out / Replace History</h1>
        <div class="card card-body table-responsive">
            <table class="table table-row-dashed">
                <thead><tr class="fw-bold"><th>Date</th><th>Product</th><th>Type</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>By</th><th>Remarks</th></tr></thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr><td>{{ $r->stock_date }}</td><td>{{ $r->product_name }}</td><td>{{ ucwords(str_replace('_', ' ', $r->stock_type)) }}</td><td>{{ $r->batch_no }}</td><td>{{ $r->expiry_date }}</td><td>{{ $r->stock_type === 'expiry_replace_in' ? $r->stock_in_quantity : $r->stock_out_quantity }}</td><td>{{ $r->done_by }}</td><td>{{ $r->remarks }}</td></tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $rows->links() }}
        </div>
    </div>
</x-default-layout>
