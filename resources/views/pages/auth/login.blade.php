<x-auth-layout>

    <form class="form w-100" method="POST" id="kt_sign_in_form" action="{{ route('login') }}">
        @csrf

        <div class="text-center mb-10">
            @if (!empty($companySetting->company_logo_two))
                <a href="/" class="d-inline-block mb-4">
                    <img alt="Logo" src="{{ url(Storage::url($companySetting->company_logo_two)) }}" style="max-height:80px; max-width:220px;">
                </a>
            @else
                <div class="ph-brand-mark"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
            @endif

            <h1 class="text-dark fw-bolder mb-2">Welcome back</h1>
            <div class="text-gray-600 fw-semibold fs-6">
                @if (!empty($companySetting->company_name))
                    {{ $companySetting->company_name }} &middot;
                @endif
                Sign in to continue
            </div>
        </div>

        <div class="fv-row mb-6">
            <label class="form-label" for="login_email">Email or Phone</label>
            <input type="text" id="login_email" placeholder="you@example.com or 01XXXXXXXXX" name="email" required autocomplete="username"
                autofocus class="form-control form-control-lg bg-transparent" value="{{ old('email') }}" />
        </div>

        <div class="fv-row mb-3">
            <label class="form-label" for="login_password">Password</label>
            <div class="position-relative">
                <input type="password" id="login_password" placeholder="Enter your password" name="password" required
                    autocomplete="current-password" class="form-control form-control-lg bg-transparent pe-12" value="" />
                <button type="button" class="ph-pass-toggle" id="ph_pass_toggle" aria-label="Show or hide password" tabindex="-1">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <div></div>
            <a href="{{ route('password.request') }}" class="link-primary">Forgot Password?</a>
        </div>

        <div class="d-grid mb-6">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-lg btn-primary">
                Sign In
            </button>
        </div>

        <div class="text-gray-500 text-center fw-semibold fs-6">
            New here?
            <a href="{{ route('register') }}" class="link-primary fw-semibold">Register</a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('ph_pass_toggle');
            var input = document.getElementById('login_password');
            if (!btn || !input) { return; }
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
            });
        });
    </script>
</x-auth-layout>
