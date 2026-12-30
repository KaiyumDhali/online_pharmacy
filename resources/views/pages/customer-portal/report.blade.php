<x-default-layout>
    <div class="card">
        <div class="card-header align-items-center">
            <h3 class="card-title">Registered Customers ({{ $customers->total() }})</h3>
            <div class="card-toolbar">
                <a href="{{ route('customer_registrations.export', $filters) }}" class="btn btn-sm btn-success">Download Excel (CSV)</a>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-5">
                <label class="form-label">Marketing link</label>
                <input type="text" class="form-control" value="{{ route('register') }}" readonly onclick="this.select()">
            </div>

            <form method="GET" class="row g-3 mb-5">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Name, pharmacy, phone or email" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3"><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}" title="From date"></div>
                <div class="col-md-3"><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}" title="To date"></div>
                <div class="col-md-1"><button class="btn btn-primary w-100">Search</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr class="fw-bold">
                            <th>SL</th><th>Name</th><th>Pharmacy Name</th><th>Phone</th><th>Email</th><th>Registered At</th><th>Last Login</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->pharmacy_name }}</td>
                                <td>{{ $customer->phone }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ optional($customer->created_at)->format('d M Y, h:i A') }}</td>
                                <td>{{ optional($customer->last_login_at)->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No registered customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    </div>
</x-default-layout>
