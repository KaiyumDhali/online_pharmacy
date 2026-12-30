{{-- Deliberately not the default layout: its sidebar and header belong to staff. --}}
@extends('layout.master')

@section('content')
    <div class="container py-10" style="max-width:640px">
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">Dashboard</h3>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-light-danger">Logout</button>
                </form>
            </div>
            <div class="card-body">
                <h2 class="mb-2">Welcome, {{ auth()->user()->name }}</h2>
                <p class="text-muted mb-7">Thank you for registering. We will contact you soon.</p>
                <table class="table table-row-bordered">
                    <tr><th>Pharmacy Name</th><td>{{ auth()->user()->pharmacy_name }}</td></tr>
                    <tr><th>Phone</th><td>{{ auth()->user()->phone }}</td></tr>
                    <tr><th>Email</th><td>{{ auth()->user()->email }}</td></tr>
                </table>
            </div>
        </div>
    </div>
@endsection
