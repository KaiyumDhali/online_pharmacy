<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Pharmacy Dashboard</h1>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="row g-5">
                <div class="col-md-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="card bg-light-danger h-100 text-decoration-none">
                        <div class="card-body"><div class="fs-2hx fw-bold text-danger">{{ $counts['expired'] }}</div>
                        <div class="fw-semibold text-gray-700">Expired batches in stock</div></div></a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="card bg-light-warning h-100 text-decoration-none">
                        <div class="card-body"><div class="fs-2hx fw-bold text-warning">{{ $counts['d30'] }}</div>
                        <div class="fw-semibold text-gray-700">Batches expiring in 30 days</div></div></a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="card bg-light-info h-100 text-decoration-none">
                        <div class="card-body"><div class="fs-2hx fw-bold text-info">{{ $counts['d90'] }}</div>
                        <div class="fw-semibold text-gray-700">Batches expiring in 90 days</div></div></a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('pharmacy.low_stock') }}" class="card bg-light-primary h-100 text-decoration-none">
                        <div class="card-body"><div class="fs-2hx fw-bold text-primary">{{ $counts['low'] }}</div>
                        <div class="fw-semibold text-gray-700">Products at / below alert level</div></div></a>
                </div>
            </div>
            <div class="row g-5 mt-1">
                <div class="col-md-3">
                    <a href="{{ route('pharmacy.prescriptions') }}" class="card bg-light h-100 text-decoration-none">
                        <div class="card-body"><div class="fs-2hx fw-bold">{{ $counts['rxToday'] }}</div>
                        <div class="fw-semibold text-gray-700">Prescriptions recorded today</div></div></a>
                </div>
            </div>
            <div class="text-muted fs-8 mt-3">Counts are refreshed every 5 minutes.</div>
        </div>
    </div>
</x-default-layout>
