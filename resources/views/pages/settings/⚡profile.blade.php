<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;
    use Toast;
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $mobile = '';

    /** @var mixed */
    public $avatar;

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

        if ($this->avatar) {
            $this->validate([
                'avatar' => 'image|max:3072',
            ]);

            $user->addMedia($this->avatar->getRealPath())
                ->usingFileName($this->avatar->getClientOriginalName())
                ->toMediaCollection('avatar');

            $this->reset('avatar');
        }

        $this->success(__('Profile updated.'));
    }

    /**
     * Remove current avatar.
     */
    public function removeAvatar(): void
    {
        $user = Auth::user();
        $user->clearMediaCollection('avatar');
        $this->reset('avatar');
        $this->success(__('Avatar removed successfully.'));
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
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h1 class="sr-only">{{ __('Profile settings') }}</h1>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your profile details, avatar, email address, and mobile number')">
        <x-form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6" autocomplete="off">
            <div class="flex items-center gap-6 pb-4 border-b border-base-200 dark:border-zinc-800">
                <label for="avatar-input" class="relative group cursor-pointer shrink-0">
                    @if ($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover border-2 border-primary/30 shadow-md group-hover:opacity-85 transition-opacity" alt="Avatar preview" />
                    @else
                        <img src="{{ auth()->user()->avatar_url }}" class="w-24 h-24 rounded-full object-cover border-2 border-base-300 shadow-md group-hover:opacity-85 transition-opacity" alt="User avatar" />
                    @endif
                    <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <x-icon name="o-camera" class="w-7 h-7 text-white" />
                    </div>
                </label>

                <input type="file" id="avatar-input" wire:model="avatar" class="hidden" accept="image/png, image/jpeg, image/jpg, image/webp" />

                <div class="flex-1 space-y-1">
                    <h3 class="font-medium text-sm dark:text-white">{{ __('Profile Picture') }}</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Click on the avatar image to upload a new picture (JPG, PNG, or WEBP up to 3MB).') }}</p>
                    @error('avatar')
                        <p class="text-xs text-error font-medium mt-1">{{ $message }}</p>
                    @enderror

                    @if (auth()->user()->hasCustomAvatar() || $avatar)
                        <div class="pt-2">
                            <x-button type="button" class="btn-ghost btn-xs text-error" wire:click="removeAvatar" icon="o-trash">
                                {{ __('Delete Avatar') }}
                            </x-button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <x-input wire:model="name" label="{{ __('Name') }}" type="text" autofocus autocomplete="off" icon="o-user" />
                </div>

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

                <div>
                    <x-input wire:model="mobile" label="{{ __('Mobile Number (Optional)') }}" type="tel" autocomplete="off" icon="o-phone" />
                </div>
            </div>

            <x-slot:actions>
                <x-button type="submit" class="btn-primary" spinner="updateProfileInformation" data-test="update-profile-button">
                    {{ __('Save') }}
                </x-button>
            </x-slot:actions>
        </x-form>
    </x-pages::settings.layout>
</section>
