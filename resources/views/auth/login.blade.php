<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="h3 mb-1">Masuk</h1>
        <p class="small mb-0" style="color: var(--berry-500);">Silakan masuk menggunakan akun Anda</p>
    </div>

    <x-auth-session-status class="mb-3 alert alert-success small" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="email@example.com">
            @error('email')
                <p class="text-danger small mt-1 mb-0">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password">{{ __('Password') }}</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Password">
            @error('password')
                <p class="text-danger small mt-1 mb-0">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small" style="color: var(--berry-700);">
                {{ __('Remember me') }}
            </label>
        </div>

        <div class="d-flex align-items-center justify-content-between pt-1">
            @if (Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="btn btn-pink">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>
