<x-default-layout>
    <div class="card"><div class="card-body">
        <h3>Invoice Edit History</h3>
        <table class="table table-bordered">
            <tr><th>Edited at</th><th>Invoice</th><th>Edited by</th><th>Before edit</th></tr>
            @forelse ($rows as $h)
                <tr><td>{{ $h->created_at }}</td><td>{{ $h->invoice_no }}</td><td>{{ $h->changed_by }}</td>
                    <td><details><summary>Show</summary>
                        @foreach (json_decode($h->stock_rows) ?? [] as $s)
                            <div>Product {{ $s->product_id }} | in {{ $s->stock_in_quantity }} | out {{ $s->stock_out_quantity }} | amount {{ $s->stock_out_total_amount > 0 ? $s->stock_out_total_amount : $s->stock_in_total_amount }} | batch {{ $s->batch_no ?: '-' }}</div>
                        @endforeach
                    </details></td></tr>
            @empty
                <tr><td colspan="4">No edited invoice yet.</td></tr>
            @endforelse
        </table>
        {{ $rows->links() }}
    </div></div>
</x-default-layout>
