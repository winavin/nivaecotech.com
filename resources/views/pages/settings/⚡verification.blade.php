<?php

use App\Enums\IndianState;
use App\Enums\VerificationStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new #[Title('Address & Verification')] class extends Component {
    use Toast, WithFileUploads;

    // Address
    public string $address_line_1 = '';
    public string $address_line_2 = '';
    public string $city = '';
    public string $state = '';
    public string $postal_code = '';
    public string $country = 'India';

    // Bank Information
    public string $bank_name = '';
    public string $account_holder_name = '';
    public string $account_number = '';
    public string $ifsc_code = '';
    public string $branch_name = '';
    /** @var mixed */
    public $bank_proof;

    // Tax Information (PAN & GST Card)
    public string $pan_number = '';
    /** @var mixed */
    public $pan_card_image;
    public string $gst_number = '';
    /** @var mixed */
    public $gst_certificate_image;

    // Aadhar Card Information
    public string $aadhar_number = '';
    /** @var mixed */
    public $aadhar_card_image;

    public function mount(): void
    {
        $user = Auth::user();
        $detail = $user->detail;

        if ($detail) {
            $this->address_line_1 = $detail->address_line_1 ?? '';
            $this->address_line_2 = $detail->address_line_2 ?? '';
            $this->city = $detail->city ?? '';
            $this->state = $detail->state ?? '';
            $this->postal_code = $detail->postal_code ?? '';
            $this->country = $detail->country ?? 'India';

            $this->bank_name = $detail->bank_name ?? '';
            $this->account_holder_name = $detail->account_holder_name ?? '';
            $this->account_number = $detail->account_number ?? '';
            $this->ifsc_code = $detail->ifsc_code ?? '';
            $this->branch_name = $detail->branch_name ?? '';

            $this->pan_number = $detail->pan_number ?? '';
            $this->gst_number = $detail->gst_number ?? '';
            $this->aadhar_number = $detail->aadhar_number ?? '';
        }
    }

    public function updateVerificationInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|digits:6',
            'country' => 'nullable|string|max:100',

            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'ifsc_code' => 'nullable|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'bank_proof' => 'nullable|image|max:3072',

            'pan_number' => 'nullable|string|max:20',
            'pan_card_image' => 'nullable|image|max:3072',

            'gst_number' => 'nullable|string|max:20',
            'gst_certificate_image' => 'nullable|image|max:3072',

            'aadhar_number' => 'nullable|digits:12',
            'aadhar_card_image' => 'nullable|image|max:3072',
        ], [
            'postal_code.digits' => 'Postal code must be a 6 digit number.',
            'aadhar_number.digits' => 'Aadhar number must be a 12 digit number.',
        ]);

        $detail = $user->getOrCreateDetail();

        $detail->fill([
            'address_line_1' => $validated['address_line_1'] ?: null,
            'address_line_2' => $validated['address_line_2'] ?: null,
            'city' => $validated['city'] ?: null,
            'state' => $validated['state'] ?: null,
            'postal_code' => $validated['postal_code'] ?: null,
            'country' => $validated['country'] ?: 'India',

            'bank_name' => $validated['bank_name'] ?: null,
            'account_holder_name' => $validated['account_holder_name'] ?: null,
            'account_number' => $validated['account_number'] ?: null,
            'ifsc_code' => $validated['ifsc_code'] ?: null,
            'branch_name' => $validated['branch_name'] ?: null,

            'pan_number' => $validated['pan_number'] ? strtoupper($validated['pan_number']) : null,
            'gst_number' => $validated['gst_number'] ? strtoupper($validated['gst_number']) : null,
            'aadhar_number' => $validated['aadhar_number'] ?: null,

            'verification_status' => VerificationStatus::ToBeVerified,
        ]);

        $detail->save();

        if ($this->pan_card_image) {
            $detail->addMedia($this->pan_card_image->getRealPath())
                ->usingFileName($this->pan_card_image->getClientOriginalName())
                ->toMediaCollection('pan_card');
            $this->reset('pan_card_image');
        }

        if ($this->gst_certificate_image) {
            $detail->addMedia($this->gst_certificate_image->getRealPath())
                ->usingFileName($this->gst_certificate_image->getClientOriginalName())
                ->toMediaCollection('gst_certificate');
            $this->reset('gst_certificate_image');
        }

        if ($this->aadhar_card_image) {
            $detail->addMedia($this->aadhar_card_image->getRealPath())
                ->usingFileName($this->aadhar_card_image->getClientOriginalName())
                ->toMediaCollection('aadhar_card');
            $this->reset('aadhar_card_image');
        }

        if ($this->bank_proof) {
            $detail->addMedia($this->bank_proof->getRealPath())
                ->usingFileName($this->bank_proof->getClientOriginalName())
                ->toMediaCollection('bank_proof');
            $this->reset('bank_proof');
        }

        $this->success(__('Details saved and submitted for verification.'));
    }

    #[Computed]
    public function userDetail(): ?\App\Models\UserDetail
    {
        return Auth::user()?->detail;
    }

    #[Computed]
    public function indianStatesOptions(): array
    {
        return array_map(fn ($state) => ['id' => $state, 'name' => $state], IndianState::options());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h1 class="sr-only">{{ __('Address & Verification Settings') }}</h1>

    <x-pages::settings.layout :heading="__('Address & Verification')" :subheading="__('Manage your address, bank details, tax (PAN), and Aadhar card details for super admin verification')">
        <!-- Verification Status Banner -->
        <div class="mb-6 p-4 rounded-xl border {{ $this->userDetail?->isVerified() ? 'bg-success/10 border-success/30 text-success' : ($this->userDetail?->isRejected() ? 'bg-error/10 border-error/30 text-error' : 'bg-warning/10 border-warning/30 text-warning') }}">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <x-icon name="{{ $this->userDetail?->isVerified() ? 'o-check-circle' : ($this->userDetail?->isRejected() ? 'o-x-circle' : 'o-clock') }}" class="w-6 h-6 shrink-0" />
                    <div>
                        <div class="font-semibold text-sm">
                            {{ __('Verification Status') }}:
                            <span class="badge {{ $this->userDetail?->verification_status?->badgeColor() ?? 'badge-warning' }} ml-1">
                                {{ $this->userDetail?->verification_status?->label() ?? 'To Be Verified' }}
                            </span>
                        </div>
                        @if ($this->userDetail?->isVerified() && $this->userDetail->verified_at)
                            <p class="text-xs opacity-80 mt-0.5">
                                {{ __('Verified on') }} {{ $this->userDetail->verified_at->format('M d, Y h:i A') }}
                                @if ($this->userDetail->verifier)
                                    {{ __('by') }} {{ $this->userDetail->verifier->name }}
                                @endif
                            </p>
                        @elseif ($this->userDetail?->isRejected())
                            <p class="text-xs font-medium mt-1">
                                {{ __('Rejection Reason') }}: {{ $this->userDetail->verification_note ?? __('Details require corrections.') }}
                            </p>
                        @else
                            <p class="text-xs opacity-80 mt-0.5">
                                {{ __('Your details are pending review by a Super Admin.') }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <x-form wire:submit="updateVerificationInformation" class="my-6 w-full space-y-8" autocomplete="off">
            <!-- Address Section -->
            <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-xl p-6 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-base-200 dark:border-zinc-800 pb-3">
                    <x-icon name="o-map-pin" class="w-5 h-5 text-primary" />
                    <h3 class="font-semibold text-base text-base-content">{{ __('Address Information') }}</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <x-input wire:model="address_line_1" label="{{ __('Address Line 1') }}" placeholder="Street address, house/flat number" icon="o-home" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input wire:model="address_line_2" label="{{ __('Address Line 2 (Optional)') }}" placeholder="Apartment, suite, landmark" icon="o-building-office" />
                    </div>

                    <div>
                        <x-input wire:model="city" label="{{ __('City / District') }}" placeholder="e.g. Ahmedabad" icon="o-map" />
                    </div>

                    <div>
                        <x-select wire:model="state" label="{{ __('State') }}" :options="$this->indianStatesOptions" placeholder="{{ __('Select State') }}" icon="o-map-pin" />
                    </div>

                    <div>
                        <x-input wire:model="postal_code" label="{{ __('Postal Code (6 Digits)') }}" placeholder="e.g. 380001" maxlength="6" icon="o-hashtag" />
                    </div>

                    <div>
                        <x-input wire:model="country" label="{{ __('Country') }}" placeholder="India" icon="o-globe-alt" readonly />
                    </div>
                </div>
            </div>

            <!-- Bank Information Section -->
            <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-xl p-6 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-base-200 dark:border-zinc-800 pb-3">
                    <x-icon name="o-building-library" class="w-5 h-5 text-primary" />
                    <h3 class="font-semibold text-base text-base-content">{{ __('Bank Account Information') }}</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input wire:model="bank_name" label="{{ __('Bank Name') }}" placeholder="e.g. State Bank of India" icon="o-building-library" />
                    </div>

                    <div>
                        <x-input wire:model="account_holder_name" label="{{ __('Account Holder Name') }}" placeholder="Full name as in bank records" icon="o-user" />
                    </div>

                    <div>
                        <x-input wire:model="account_number" label="{{ __('Account Number') }}" placeholder="e.g. 1234567890" icon="o-credit-card" />
                    </div>

                    <div>
                        <x-input wire:model="ifsc_code" label="{{ __('IFSC Code') }}" placeholder="e.g. SBIN0001234" class="uppercase" icon="o-identification" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input wire:model="branch_name" label="{{ __('Branch Name & City') }}" placeholder="e.g. MG Road Branch, Ahmedabad" icon="o-map-pin" />
                    </div>

                    <!-- Bank Proof Image Upload -->
                    <div class="md:col-span-2 space-y-2">
                        <x-file wire:model="bank_proof" label="{{ __('Bank Proof Document (Cancelled Cheque / Passbook Photo)') }}" accept="image/png, image/jpeg, image/jpg, image/webp" />

                        @if ($this->userDetail?->bank_proof_url)
                            <div class="flex items-center gap-3 pt-1">
                                <span class="text-xs text-gray-500 font-medium">{{ __('Uploaded Document:') }}</span>
                                <a href="{{ $this->userDetail->bank_proof_url }}" target="_blank" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                                    <x-icon name="o-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                                    {{ __('View Current Bank Proof') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tax Information (PAN & GST) Section -->
            <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-xl p-6 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-base-200 dark:border-zinc-800 pb-3">
                    <x-icon name="o-document-text" class="w-5 h-5 text-primary" />
                    <h3 class="font-semibold text-base text-base-content">{{ __('Tax Information (PAN & GST)') }}</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input wire:model="pan_number" label="{{ __('PAN Card Number') }}" placeholder="e.g. ABCDE1234F" class="uppercase" maxlength="10" icon="o-identification" />
                    </div>

                    <div>
                        <x-file wire:model="pan_card_image" label="{{ __('PAN Card Photo / Document Image') }}" accept="image/png, image/jpeg, image/jpg, image/webp" />

                        @if ($this->userDetail?->pan_card_url)
                            <div class="flex items-center gap-3 pt-1">
                                <span class="text-xs text-gray-500 font-medium">{{ __('Uploaded Document:') }}</span>
                                <a href="{{ $this->userDetail->pan_card_url }}" target="_blank" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                                    <x-icon name="o-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                                    {{ __('View Current PAN Card') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <div>
                        <x-input wire:model="gst_number" label="{{ __('GST Number (Optional)') }}" placeholder="e.g. 22AAAAA0000A1Z5" class="uppercase" maxlength="15" icon="o-identification" />
                    </div>

                    <div>
                        <x-file wire:model="gst_certificate_image" label="{{ __('GST Certificate Photo / Document Image') }}" accept="image/png, image/jpeg, image/jpg, image/webp" />

                        @if ($this->userDetail?->gst_certificate_url)
                            <div class="flex items-center gap-3 pt-1">
                                <span class="text-xs text-gray-500 font-medium">{{ __('Uploaded Document:') }}</span>
                                <a href="{{ $this->userDetail->gst_certificate_url }}" target="_blank" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                                    <x-icon name="o-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                                    {{ __('View Current GST Certificate') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Aadhar Card Section -->
            <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-xl p-6 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-base-200 dark:border-zinc-800 pb-3">
                    <x-icon name="o-identification" class="w-5 h-5 text-primary" />
                    <h3 class="font-semibold text-base text-base-content">{{ __('Aadhar Card Information') }}</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input wire:model="aadhar_number" label="{{ __('Aadhar Card Number (12 Digits)') }}" placeholder="e.g. 123456789012" maxlength="12" icon="o-hashtag" />
                    </div>

                    <div>
                        <x-file wire:model="aadhar_card_image" label="{{ __('Aadhar Card Photo / Document Image') }}" accept="image/png, image/jpeg, image/jpg, image/webp" />

                        @if ($this->userDetail?->aadhar_card_url)
                            <div class="flex items-center gap-3 pt-1">
                                <span class="text-xs text-gray-500 font-medium">{{ __('Uploaded Document:') }}</span>
                                <a href="{{ $this->userDetail->aadhar_card_url }}" target="_blank" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                                    <x-icon name="o-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                                    {{ __('View Current Aadhar Card') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-slot:actions>
                <x-button type="submit" class="btn-primary" spinner="updateVerificationInformation">
                    {{ __('Save Details') }}
                </x-button>
            </x-slot:actions>
        </x-form>
    </x-pages::settings.layout>
</section>
