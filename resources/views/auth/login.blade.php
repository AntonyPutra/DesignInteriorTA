<x-guest-layout>
    <a href="{{ route('home') }}" class="login-brand">
        <img src="{{ asset('assets/images/logo-mark.png') }}?v=3"
             onerror="this.onerror=null; this.src='/assets/images/logo-mark.png?v=3';"
             alt="Pratama Design Studio"
             class="login-logo-img">
        <h1 class="login-title">Admin Panel</h1>
        <p class="login-subtitle">Pratama Design Studio</p>
    </a>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="login-field">
            <div class="login-input-wrap">
                <span class="login-input-icon" aria-hidden="true">
                    <i class="fas fa-user"></i>
                </span>
                <input id="email"
                       class="login-input"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="admin@pratamaid.com" />
            </div>
            @error('email')
                <p class="login-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="login-field" style="margin-bottom: 10px;">
            <div class="login-input-wrap">
                <span class="login-input-icon" aria-hidden="true">
                    <i class="fas fa-key"></i>
                </span>
                <input id="password"
                       class="login-input"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••••••" />
            </div>
            @error('password')
                <p class="login-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="login-meta-row">
            <label for="remember_me" class="login-remember">
                <input id="remember_me" type="checkbox" name="remember" class="login-checkbox-input">
                <span class="login-checkbox-box" aria-hidden="true">
                    <svg class="login-checkbox-tick" viewBox="0 0 12 10">
                        <polyline points="1.5 5.2 4.5 8.2 10.5 1.8"></polyline>
                    </svg>
                </span>
                <span>Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="login-forgot" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div>
            <button type="submit" class="login-submit-btn">
                <span>Login</span>
            </button>
        </div>
    </form>
</x-guest-layout>
