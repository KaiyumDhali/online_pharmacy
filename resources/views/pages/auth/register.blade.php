<x-auth-layout>

    {{-- plain POST: the theme's sign-up script is a demo that never saves anything --}}
    <form class="form w-100" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="text-center mb-10">
            <div class="ph-brand-mark"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
            <h1 class="text-dark fw-bolder mb-2">Create your account</h1>
            <div class="text-gray-600 fw-semibold fs-6">Register to continue</div>
        </div>

        @foreach ([
            ['name', 'Name', 'text', 'name'],
            ['pharmacy_name', 'Pharmacy Name', 'text', 'organization'],
            ['phone', 'Phone', 'tel', 'tel'],
            ['email', 'Email', 'email', 'email'],
            ['password', 'Password (at least 8 characters)', 'password', 'new-password'],
            ['password_confirmation', 'Confirm Password', 'password', 'new-password'],
        ] as [$field, $label, $type, $autocomplete])
            <div class="mb-5">
                <label class="form-label required" for="{{ $field }}">{{ $label }}</label>
                <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}" required
                    class="form-control bg-transparent @error($field) is-invalid @enderror"
                    value="{{ $type === 'password' ? '' : old($field) }}">
                @error($field)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <div class="d-grid mb-6">
            <button type="submit" class="btn btn-lg btn-primary">Register</button>
        </div>

        <div class="text-gray-500 text-center fw-semibold fs-6">
            Already registered?
            <a href="{{ route('login') }}" class="link-primary fw-semibold">Sign in</a>
        </div>
    </form>

</x-auth-layout>
