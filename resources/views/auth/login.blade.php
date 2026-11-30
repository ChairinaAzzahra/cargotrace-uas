<x-guest-layout>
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

        <div class="mt-4 text-center text-xs text-slate-600">
            New customer?
            <a href="{{ route('register') }}" class="font-bold text-navy-900 hover:underline">
                Register an account here
            </a>
        </div>
    </form>

    <!-- Demo Accounts Info Box -->
    <div class="mt-6 pt-5 border-t border-beige-200">
        <div class="rounded-xl bg-beige-50 border border-beige-300/80 p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-extrabold uppercase tracking-wider text-navy-950">Demo Accounts</span>
                <span class="text-[11px] font-mono text-slate-500">Password: <strong class="text-navy-900">password</strong></span>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-beige-200">
                    <div>
                        <span class="inline-block px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-navy-900 text-beige-100 mr-1.5">Admin</span>
                        <span class="font-mono text-slate-700">admin@cargotrace.com</span>
                    </div>
                    <button type="button" onclick="fillDemoLogin('admin@cargotrace.com')" class="text-[11px] font-bold text-navy-800 hover:text-navy-950 underline">Use</button>
                </div>
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-beige-200">
                    <div>
                        <span class="inline-block px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-sky-700 text-white mr-1.5">Operator</span>
                        <span class="font-mono text-slate-700">operator@cargotrace.com</span>
                    </div>
                    <button type="button" onclick="fillDemoLogin('operator@cargotrace.com')" class="text-[11px] font-bold text-navy-800 hover:text-navy-950 underline">Use</button>
                </div>
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-beige-200">
                    <div>
                        <span class="inline-block px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-600 text-white mr-1.5">Customer</span>
                        <span class="font-mono text-slate-700">customer@globaltrade.com</span>
                    </div>
                    <button type="button" onclick="fillDemoLogin('customer@globaltrade.com')" class="text-[11px] font-bold text-navy-800 hover:text-navy-950 underline">Use</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemoLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>
