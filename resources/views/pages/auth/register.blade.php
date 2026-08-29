<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an Account')" :description="__('Enter your details below to get started')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6" autocomplete="off">
            @csrf
            <!-- Name -->
            <x-input
                name="name"
                error-field="name"
                label="{{ __('Name') }}"
                value="{{ old('name') }}"
                type="text"
                required
                autofocus
                autocomplete="off"
                placeholder="{{ __('Full name') }}"
                icon="o-user"
            />

            <!-- Email Address -->
            <x-input
                name="email"
                error-field="email"
                label="{{ __('Email address') }}"
                value="{{ old('email') }}"
                type="email"
                required
                autocomplete="off"
                placeholder="name@nivaecotech.com"
                icon="o-envelope"
            />

            <!-- Password -->
            <x-input
                name="password"
                error-field="password"
                label="{{ __('Password') }}"
                type="password"
                required
                autocomplete="new-password"
                placeholder="{{ __('Create password') }}"
                icon="o-key"
            />

            <!-- Confirm Password -->
            <x-input
                name="password_confirmation"
                error-field="password_confirmation"
                label="{{ __('Confirm password') }}"
                type="password"
                required
                autocomplete="new-password"
                placeholder="{{ __('Confirm password') }}"
                icon="o-key"
            />

            <x-slot:actions>
                <x-button type="submit" class="btn-primary w-full shadow-lg" data-test="register-user-button">
                    {{ __('Create Account') }}
                </x-button>
            </x-slot:actions>
        </x-form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-[#F7F5EE]/75">
            <span>{{ __('Already have an account?') }}</span>
            <a href="{{ route('login') }}" class="text-[#F6A753] hover:text-[#EE7532] hover:underline font-semibold transition-colors" wire:navigate>{{ __('Log in') }}</a>
        </div>
    </div>
</x-layouts::auth>
