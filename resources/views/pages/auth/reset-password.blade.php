<x-layouts::auth :title="__('Reset password')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Set New Password')" :description="__('Please enter your new password below')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6" autocomplete="off">
            @csrf
            <!-- Token -->
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <!-- Email Address -->
            <x-input
                name="email"
                error-field="email"
                value="{{ request('email') }}"
                label="{{ __('Email') }}"
                type="email"
                required
                autocomplete="off"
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
                placeholder="{{ __('Enter new password') }}"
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
                placeholder="{{ __('Confirm new password') }}"
                icon="o-key"
            />

            <x-slot:actions>
                <x-button type="submit" class="btn-primary w-full shadow-lg" data-test="reset-password-button">
                    {{ __('Reset Password') }}
                </x-button>
            </x-slot:actions>
        </x-form>
    </div>
</x-layouts::auth>
