<x-layouts::auth :title="__('Email verification')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Verify Your Email')" :description="__('Please verify your email address by clicking on the link we just emailed to you.')" />

        @if (session('status') == 'verification-link-sent')
            <div class="font-medium text-xs sm:text-sm px-4 py-2.5 rounded-xl bg-[#22c55e]/15 border border-[#22c55e]/30 text-[#86efac] text-center shadow-xs">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="flex flex-col items-center justify-between space-y-4">
            <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                @csrf
                <x-button type="submit" class="btn-primary w-full shadow-lg">
                    {{ __('Resend verification email') }}
                </x-button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <x-button type="submit" class="btn-ghost w-full text-sm border border-[#EE7532]/35 text-[#F7F5EE] hover:border-[#F6A753]" data-test="logout-button">
                    {{ __('Log out') }}
                </x-button>
            </form>
        </div>
    </div>
</x-layouts::auth>
