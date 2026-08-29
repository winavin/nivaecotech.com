<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Sign In to Account')" :description="__('Enter your credentials below to access your portal')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify />

        <x-form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6" autocomplete="off">
            @csrf

            <!-- Email Address -->
            <x-input
                name="email"
                error-field="email"
                label="{{ __('Email address') }}"
                value="{{ old('email') }}"
                type="email"
                required
                autofocus
                autocomplete="off"
                placeholder="name@nivaecotech.com"
                icon="o-envelope"
            />

            <!-- Password -->
            <div class="relative">
                <x-input
                    name="password"
                    error-field="password"
                    label="{{ __('Password') }}"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('Enter password') }}"
                    icon="o-key"
                />

                @if (Route::has('password.request'))
                    <a class="absolute top-0 text-xs sm:text-sm end-0 text-[#F6A753] hover:text-[#EE7532] hover:underline font-medium transition-colors" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <!-- Remember Me -->
            <x-checkbox name="remember" label="{{ __('Remember me') }}" :checked="old('remember')" />

            <x-slot:actions>
                <x-button type="submit" class="btn-primary w-full shadow-lg" data-test="login-button">
                    {{ __('Sign In') }}
                </x-button>
            </x-slot:actions>
        </x-form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-[#F7F5EE]/75">
                <span>{{ __('Don\'t have an account?') }}</span>
                <a href="{{ route('register') }}" class="text-[#F6A753] hover:text-[#EE7532] hover:underline font-semibold transition-colors" wire:navigate>{{ __('Sign up') }}</a>
            </div>
        @endif
    </div>
</x-layouts::auth>
