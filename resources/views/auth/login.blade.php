<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">ERP UD. ERICK TOBING</h2>
        <p class="text-xs text-gray-500">Sistem Informasi Enterprise Distribusi Bawang &amp; Rempah</p>
    </div>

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
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-5 pt-3 border-t border-gray-200 text-xs text-gray-500">
        <p class="font-semibold mb-1">Akun Demo 6 Peran RBAC (Password: <code>1234</code>):</p>
        <div class="grid grid-cols-2 gap-1">
            <span>• Owner: <code>superadmin@gmail.com</code></span>
            <span>• Purchasing: <code>purchasing@gmail.com</code></span>
            <span>• Warehouse: <code>warehouse@gmail.com</code></span>
            <span>• Driver: <code>driver@gmail.com</code></span>
            <span>• Finance: <code>finance@gmail.com</code></span>
            <span>• HR: <code>hr@gmail.com</code></span>
        </div>
    </div>
</x-guest-layout>
