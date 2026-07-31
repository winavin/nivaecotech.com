<x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Forgot password')" :description="__('Enter your email to receive a password reset link')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <x-input
                name="email"
                error-field="email"
                label="{{ __('Email address') }}"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
                icon="o-envelope"
            />

            <x-slot:actions>
                <x-button type="submit" class="btn-primary w-full" data-test="email-password-reset-link-button">
                    {{ __('Email password reset link') }}
                </x-button>
            </x-slot:actions>
        </x-form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-gray-500">
            <span>{{ __('Or, return to') }}</span>
            <a href="{{ route('login') }}" class="text-primary hover:underline font-medium" wire:navigate>{{ __('log in') }}</a>
        </div>
    </div>
</x-layouts::auth>
