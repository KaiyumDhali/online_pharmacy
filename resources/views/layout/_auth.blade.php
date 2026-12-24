@extends('layout.master')

@section('content')
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="ph-auth">
            {{-- form side --}}
            <div class="ph-auth-form">
                <div class="ph-auth-card">
                    {{ $slot }}
                    <div class="text-center text-muted fs-8 mt-10">
                        &copy; {{ date('Y') }} {{ $company_name ?? 'Pharmacy Management System' }}. All rights reserved.
                    </div>
                </div>
            </div>

            {{-- brand side --}}
            <div class="ph-auth-aside">
                <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="75" cy="75" r="70" fill="rgba(255,255,255,.10)"/>
                    <rect x="62" y="30" width="26" height="90" rx="8" fill="#fff"/>
                    <rect x="30" y="62" width="90" height="26" rx="8" fill="#fff"/>
                    <g transform="rotate(-35 75 75)">
                        <rect x="48" y="62" width="54" height="26" rx="13" fill="#0e8f7e"/>
                        <path d="M75 62h14a13 13 0 010 26H75z" fill="#8ff0e0"/>
                    </g>
                </svg>
                <h2>Smart Pharmacy Management</h2>
                <p class="lead">Billing, stock, expiry and prescriptions &mdash; everything your pharmacy needs in one fast, reliable system.</p>
                <ul class="ph-auth-features">
                    <li><i class="fa-solid fa-circle-check"></i><span>Fast billing with product, generic &amp; barcode search &mdash; built for 40,000+ medicines</span></li>
                    <li><i class="fa-solid fa-circle-check"></i><span>Batch &amp; expiry tracking, earliest-expiry-first selling</span></li>
                    <li><i class="fa-solid fa-circle-check"></i><span>Prescription &amp; controlled drug register</span></li>
                    <li><i class="fa-solid fa-circle-check"></i><span>Low stock alerts and reorder suggestions</span></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
