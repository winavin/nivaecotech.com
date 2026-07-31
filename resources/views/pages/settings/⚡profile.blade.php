<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Mary\Traits\Toast;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;
    use Toast;

    public string $name = '';
    public string $email = '';
    public string $mobile = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email ?? '';
        $this->mobile = Auth::user()->mobile ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));
        $validated['email'] = $validated['email'] ?: null;
        $validated['mobile'] = $validated['mobile'] ?: null;

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->success(__('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h1 class="sr-only">{{ __('Profile settings') }}</h1>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your profile details, email address, and mobile number')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6" autocomplete="off">
            <x-input wire:model="name" label="{{ __('Name') }}" type="text" required autofocus autocomplete="off" icon="o-user" />

            <div>
                <x-input wire:model="email" label="{{ __('Email Address (Optional)') }}" type="email" autocomplete="off" icon="o-envelope" />

                @if ($this->hasUnverifiedEmail)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ __('Your email address is unverified.') }}

                            <button type="button" class="text-primary hover:underline text-sm cursor-pointer ml-1" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm font-medium text-success">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <x-input wire:model="mobile" label="{{ __('Mobile Number (Optional)') }}" type="tel" autocomplete="off" icon="o-phone" />

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <x-button type="submit" class="btn-primary" data-test="update-profile-button">
                        {{ __('Save') }}
                    </x-button>
                </div>
            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif
    </x-pages::settings.layout>
</section>
