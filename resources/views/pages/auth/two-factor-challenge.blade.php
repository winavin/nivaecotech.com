<x-layouts::auth :title="__('Two-factor authentication')">
    <div class="flex flex-col gap-6">
        <div
            class="relative w-full h-auto"
            x-cloak
            x-data="{
                showRecoveryInput: @js($errors->has('recovery_code')),
                code: '',
                recovery_code: '',
                focusOtp() {
                    this.$nextTick(() => this.$refs.code?.focus());
                },
                init() {
                    if (! this.showRecoveryInput) {
                        this.focusOtp();
                    }
                },
                toggleInput() {
                    this.showRecoveryInput = !this.showRecoveryInput;

                    this.code = '';
                    this.recovery_code = '';

                    $nextTick(() => {
                        this.showRecoveryInput
                            ? this.$refs.recovery_code?.focus()
                            : this.focusOtp();
                    });
                },
            }"
        >
            <div x-show="!showRecoveryInput">
                <x-auth-header
                    :title="__('Authentication Code')"
                    :description="__('Enter the authentication code provided by your authenticator application.')"
                />
            </div>

            <div x-show="showRecoveryInput">
                <x-auth-header
                    :title="__('Recovery Code')"
                    :description="__('Please confirm access to your account by entering one of your emergency recovery codes.')"
                />
            </div>

            <x-form method="POST" action="{{ route('two-factor.login.store') }}">
                @csrf

                <div class="space-y-5 text-center">
                    <div x-show="!showRecoveryInput">
                        <div class="my-5">
                            <x-input
                                type="text"
                                name="code"
                                error-field="code"
                                x-ref="code"
                                x-model="code"
                                placeholder="000000"
                                class="text-center tracking-widest text-xl font-['IBM_Plex_Mono']"
                                icon="o-key"
                            />
                        </div>
                    </div>

                    <div x-show="showRecoveryInput">
                        <div class="my-5">
                            <x-input
                                type="text"
                                name="recovery_code"
                                error-field="recovery_code"
                                x-ref="recovery_code"
                                x-bind:required="showRecoveryInput"
                                autocomplete="one-time-code"
                                x-model="recovery_code"
                                placeholder="xxxx-xxxx-xxxx"
                                class="text-center font-['IBM_Plex_Mono'] tracking-wider"
                                icon="o-shield-check"
                            />
                        </div>
                    </div>

                    <x-slot:actions>
                        <x-button
                            type="submit"
                            class="btn-primary w-full shadow-lg"
                        >
                            {{ __('Continue') }}
                        </x-button>
                    </x-slot:actions>
                </div>

                <div class="mt-5 space-x-1 text-sm leading-5 text-center text-[#F7F5EE]/75">
                    <span>{{ __('or you can') }}</span>
                    <button type="button" class="inline font-semibold text-[#F6A753] hover:text-[#EE7532] hover:underline cursor-pointer transition-colors" @click="toggleInput()">
                        <span x-show="!showRecoveryInput">{{ __('login using a recovery code') }}</span>
                        <span x-show="showRecoveryInput">{{ __('login using an authentication code') }}</span>
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</x-layouts::auth>
