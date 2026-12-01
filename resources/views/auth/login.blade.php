<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-extrabold text-ink-900">Giriş Yap</h1>
        <p class="text-sm text-ink-500 mt-1">Hesabınıza giriş yapın</p>
    </div>

    @if (config('app.demo_login'))
        <div class="mb-6 rounded-lg border border-primary-200 bg-primary-50 p-4 text-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-wider text-primary-700">Demo hesaplar · şifre: <span class="font-mono">sifre1234</span></p>
                    <p class="mt-2 text-ink-700">Müşteri: <span class="select-all font-mono font-semibold text-ink-900">musteri@alba.test</span></p>
                    <p class="mt-1 text-ink-700">Yönetici: <span class="select-all font-mono font-semibold text-ink-900">admin@alba.test</span>
                        <a href="{{ url('/admin') }}" class="ms-1 font-semibold text-primary-700 underline">/admin</a></p>
                    <p class="mt-2 text-xs text-ink-500">Demo veriler her gece sıfırlanır. Ödeme alınmaz.</p>
                </div>
                <button type="button"
                        onclick="document.getElementById('email').value='musteri@alba.test';document.getElementById('password').value='sifre1234';"
                        class="shrink-0 rounded-md bg-white px-3 py-2 text-xs font-semibold text-primary-700 ring-1 ring-primary-200 transition hover:bg-primary-100">
                    Müşteri olarak doldur
                </button>
            </div>
        </div>
    @endif

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
