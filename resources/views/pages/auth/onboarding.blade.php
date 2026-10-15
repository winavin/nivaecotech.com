<?php

use App\Enums\IndianState;
use App\Enums\UserStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new #[Title('Complete Onboarding')] #[Layout('layouts.auth.card')] class extends Component {
    use Toast, WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $mobile = '';
    public string $address_line_1 = '';
    public string $address_line_2 = '';
    public string $city = '';
    public string $state = '';
    public string $postal_code = '';
    public string $country = 'India';

    /** @var mixed */
    public $avatar;

    public function mount(): void
    {
        $user = Auth::user();

        if (! $user) {
            $this->redirectRoute('login');
            return;
        }

        // If user already active, redirect to dashboard
        if ($user->status === UserStatus::Active) {
            $this->redirectRoute('dashboard');
            return;
        }

        $this->name = $user->name ?? '';
        $this->email = $user->email ?? '';
        $this->mobile = $user->mobile ?? '';

        $detail = $user->detail;
        if ($detail) {
            $this->address_line_1 = $detail->address_line_1 ?? '';
            $this->address_line_2 = $detail->address_line_2 ?? '';
            $this->city = $detail->city ?? '';
            $this->state = $detail->state ?? '';
            $this->postal_code = $detail->postal_code ?? '';
            $this->country = $detail->country ?? 'India';
        }
    }

    #[Computed]
    public function states(): array
    {
        return array_map(fn ($state) => [
            'id' => $state->value,
            'name' => $state->label(),
        ], IndianState::cases());
    }

    public function completeOnboarding(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|max:3072',
        ]);

        $user = Auth::user();

        // 1. Update basic user details
        $user->name = $this->name;
        $user->mobile = $this->mobile ?: null;
        $user->status = UserStatus::Active;
        $user->save();

        // 2. Update address details
        $detail = $user->getOrCreateDetail();
        $detail->fill([
            'address_line_1' => $this->address_line_1 ?: null,
            'address_line_2' => $this->address_line_2 ?: null,
            'city' => $this->city ?: null,
            'state' => $this->state ?: null,
            'postal_code' => $this->postal_code ?: null,
            'country' => $this->country ?: 'India',
        ]);
        $detail->save();

        // 3. Process avatar if uploaded
        if ($this->avatar) {
            $user->addMedia($this->avatar->getRealPath())
                ->usingFileName($this->avatar->getClientOriginalName())
                ->toMediaCollection('avatar');
        }

        $this->success(__('Welcome aboard! Your profile has been activated.'), position: 'toast-top toast-center');

        $this->redirectIntended(default: route('dashboard', absolute: false));
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirectRoute('login');
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-xl mx-auto">
    <!-- Header -->
    <div class="text-center space-y-2">
        <div class="inline-flex items-center justify-center p-3.5 bg-[#EE7532]/15 text-[#F6A753] border border-[#EE7532]/30 rounded-2xl mb-1 shadow-md">
            <x-icon name="o-sparkles" class="w-8 h-8" />
        </div>
        <h1 class="font-['Space_Grotesk'] text-2xl sm:text-3xl font-bold tracking-tight text-[#F7F5EE]">
            {{ __('Welcome to :app', ['app' => config('app.name', 'Niva Ecotech')]) }}
        </h1>
        <p class="text-sm text-[#F7F5EE]/75 font-['Inter']">
            {{ __('Please complete your profile details to finalize your onboarding and activate your portal.') }}
        </p>
    </div>

    <!-- Onboarding Step Indicator -->
    <div class="flex items-center justify-between px-5 py-3 rounded-xl bg-[#0A1614]/60 border border-[#EE7532]/25 text-xs font-medium text-[#F7F5EE]">
        <div class="flex items-center gap-2.5">
            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-r from-[#F6A753] to-[#EE7532] text-[#0A1614] font-bold text-xs font-['IBM_Plex_Mono'] shadow-sm">1</span>
            <span class="font-['Space_Grotesk'] font-semibold text-[#F6A753]">{{ __('Profile Setup') }}</span>
        </div>
        <div class="h-px flex-1 mx-4 bg-[#EE7532]/25"></div>
        <div class="flex items-center gap-2.5 text-[#F7F5EE]/50">
            <span class="flex h-6 w-6 items-center justify-center rounded-full border border-[#EE7532]/30 text-xs font-['IBM_Plex_Mono']">2</span>
            <span class="font-['Space_Grotesk']">{{ __('Ready to Explore') }}</span>
        </div>
    </div>

    <!-- Form -->
    <form wire:submit="completeOnboarding" class="space-y-6">
        <!-- Avatar Upload Section -->
        <div class="flex flex-col sm:flex-row items-center gap-4 p-4 rounded-xl border border-dashed border-[#EE7532]/30 bg-[#0A1614]/40">
            <div class="relative shrink-0">
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Preview" class="w-20 h-20 rounded-full object-cover border-2 border-[#EE7532] shadow-md" />
                @else
                    <div class="w-20 h-20 rounded-full bg-[#153A35] flex items-center justify-center text-[#F6A753] text-2xl font-bold font-['Space_Grotesk'] border border-[#EE7532]/30 shadow-inner">
                        {{ substr($name ?: 'U', 0, 1) }}
                    </div>
                @endif
                <div wire:loading wire:target="avatar" class="absolute inset-0 bg-black/60 rounded-full flex items-center justify-center">
                    <span class="loading loading-spinner loading-sm text-[#F6A753]"></span>
                </div>
            </div>

            <div class="flex-1 space-y-1 text-center sm:text-left">
                <label class="font-semibold text-sm text-[#F7F5EE] block font-['Space_Grotesk']">
                    {{ __('Profile Photo') }}
                </label>
                <p class="text-xs text-[#F7F5EE]/70">
                    {{ __('Upload a photo for your team directory (PNG, JPG up to 3MB).') }}
                </p>
                <div class="pt-1.5">
                    <input
                        type="file"
                        wire:model="avatar"
                        id="avatar_input"
                        accept="image/png,image/jpeg,image/webp"
                        class="file-input file-input-bordered file-input-primary file-input-xs w-full max-w-xs border-[#EE7532]/30 text-[#F7F5EE]"
                    />
                </div>
                @error('avatar') <p class="text-xs text-error font-medium pt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Personal Info Section -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#F6A753] font-['IBM_Plex_Mono'] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#EE7532]"></span>
                {{ __('Personal Information') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Full Name -->
                <div class="md:col-span-2">
                    <x-input
                        wire:model="name"
                        label="{{ __('Full Name') }} *"
                        placeholder="{{ __('Enter your full name') }}"
                        icon="o-user"
                        required
                    />
                </div>

                <!-- Email Address (Read-only verified from mail login) -->
                <div>
                    <x-input
                        wire:model="email"
                        label="{{ __('Email Address') }}"
                        icon="o-envelope"
                        readonly
                        disabled
                        class="opacity-75 cursor-not-allowed"
                        hint="{{ __('Connected mail account') }}"
                    />
                </div>

                <!-- Mobile Phone -->
                <div>
                    <x-input
                        wire:model="mobile"
                        label="{{ __('Mobile Number') }}"
                        placeholder="+91 9876543210"
                        icon="o-phone"
                    />
                </div>
            </div>
        </div>

        <!-- Address Info Section -->
        <div class="space-y-4 pt-2">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#F6A753] font-['IBM_Plex_Mono'] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#EE7532]"></span>
                {{ __('Location & Address') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <x-input
                        wire:model="address_line_1"
                        label="{{ __('Address Line 1') }}"
                        placeholder="{{ __('Street address, apartment, suite') }}"
                        icon="o-map-pin"
                    />
                </div>

                <div>
                    <x-input
                        wire:model="city"
                        label="{{ __('City') }}"
                        placeholder="{{ __('e.g. Pune, Mumbai, Delhi') }}"
                        icon="o-building-office-2"
                    />
                </div>

                <div>
                    <x-select
                        wire:model="state"
                        label="{{ __('State') }}"
                        :options="$this->states"
                        placeholder="{{ __('Select state') }}"
                        icon="o-map"
                    />
                </div>

                <div>
                    <x-input
                        wire:model="postal_code"
                        label="{{ __('Postal Code / PIN') }}"
                        placeholder="411001"
                        icon="o-hashtag"
                    />
                </div>

                <div>
                    <x-input
                        wire:model="country"
                        label="{{ __('Country') }}"
                        icon="o-globe-alt"
                    />
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#EE7532]/20">
            <button
                type="button"
                wire:click="logout"
                class="btn btn-ghost btn-sm text-[#F7F5EE]/70 hover:text-error order-2 sm:order-1"
            >
                <x-icon name="o-arrow-left-on-rectangle" class="w-4 h-4" />
                {{ __('Log out & finish later') }}
            </button>

            <button
                type="submit"
                class="btn-primary w-full sm:w-auto px-8 py-2.5 rounded-lg font-bold shadow-lg order-1 sm:order-2 flex items-center justify-center gap-2 cursor-pointer"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="completeOnboarding">{{ __('Complete Setup & Get Started') }}</span>
                <span wire:loading wire:target="completeOnboarding" class="flex items-center gap-2">
                    <span class="loading loading-spinner loading-xs"></span>
                    {{ __('Saving profile...') }}
                </span>
                <x-icon name="o-arrow-right" class="w-4 h-4" wire:loading.remove wire:target="completeOnboarding" />
            </button>
        </div>
    </form>
</div>
