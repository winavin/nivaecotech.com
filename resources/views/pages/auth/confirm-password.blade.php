<x-layouts::auth :title="__('Confirm password')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Confirm Password')"
            :description="__('This is a secure area of the application. Please confirm your password before continuing.')"
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify
            options-route="passkey.confirm-options"
            submit-route="passkey.confirm"
            :label="__('Confirm with passkey')"
            :loading-label="__('Confirming...')"
            :separator="__('Or confirm with password')"
        />

        <x-form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-6">
            @csrf

            <x-input
                name="password"
                error-field="password"
                label="{{ __('Password') }}"
                type="password"
                required
                autocomplete="current-password"
                placeholder="{{ __('Enter current password') }}"
                icon="o-key"
            />

            <x-slot:actions>
                <x-button type="submit" class="btn-primary w-full shadow-lg" data-test="confirm-password-button">
                    {{ __('Confirm') }}
                </x-button>
            </x-slot:actions>
        </x-form>
    </div>
</x-layouts::auth>
