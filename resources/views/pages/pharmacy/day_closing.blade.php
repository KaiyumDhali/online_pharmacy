<x-default-layout>
    <div class="card"><div class="card-body">
        <h3>Day Closing: {{ $date }}</h3>
        <form method="GET" class="d-flex gap-3 my-4">
            <input type="date" name="date" value="{{ $date }}" class="form-control w-auto">
            <button class="btn btn-primary">Show</button>
        </form>
        <p>Total sales: <b>{{ number_format($sales, 2) }}</b> | Sales return: <b>{{ number_format($returns, 2) }}</b></p>
        <table class="table table-bordered">
            <tr><th>Account</th><th class="text-end">In</th><th class="text-end">Out</th><th class="text-end">Net</th></tr>
            @forelse ($accounts as $a)
                <tr><td>{{ $a->account_name }}</td><td class="text-end">{{ number_format($a->money_in, 2) }}</td>
                    <td class="text-end">{{ number_format($a->money_out, 2) }}</td>
                    <td class="text-end">{{ number_format($a->money_in - $a->money_out, 2) }}</td></tr>
            @empty
                <tr><td colspan="4">No transaction on this date.</td></tr>
            @endforelse
        </table>
    </div></div>
</x-default-layout>
