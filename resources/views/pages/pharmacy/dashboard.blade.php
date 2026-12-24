<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Pharmacy Dashboard</h1>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="row g-5">
                <div class="col-sm-6 col-xl-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="ph-tile is-danger {{ $counts['expired'] ? 'is-alert' : '' }}">
                        <span class="ph-ico"><i class="fa-solid fa-circle-xmark"></i></span>
                        <span><span class="ph-num d-block">{{ number_format($counts['expired']) }}</span><span class="ph-lbl">Expired batches in stock</span></span>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="ph-tile is-warning">
                        <span class="ph-ico"><i class="fa-solid fa-hourglass-end"></i></span>
                        <span><span class="ph-num d-block">{{ number_format($counts['d30']) }}</span><span class="ph-lbl">Batches expiring in 30 days</span></span>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="{{ route('pharmacy.expiry') }}" class="ph-tile is-info">
                        <span class="ph-ico"><i class="fa-solid fa-calendar-days"></i></span>
                        <span><span class="ph-num d-block">{{ number_format($counts['d90']) }}</span><span class="ph-lbl">Batches expiring in 90 days</span></span>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="{{ route('pharmacy.low_stock') }}" class="ph-tile is-primary">
                        <span class="ph-ico"><i class="fa-solid fa-box-open"></i></span>
                        <span><span class="ph-num d-block">{{ number_format($counts['low']) }}</span><span class="ph-lbl">Products at / below alert level</span></span>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <a href="{{ route('pharmacy.prescriptions') }}" class="ph-tile is-success">
                        <span class="ph-ico"><i class="fa-solid fa-file-prescription"></i></span>
                        <span><span class="ph-num d-block">{{ number_format($counts['rxToday']) }}</span><span class="ph-lbl">Prescriptions recorded today</span></span>
                    </a>
                </div>
            </div>
            <div class="text-muted fs-8 mt-4">Counts refresh every 5 minutes.</div>
        </div>
    </div>
</x-default-layout>
