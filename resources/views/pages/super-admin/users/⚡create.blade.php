<?php

use App\Enums\IndianState;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Create User')] class extends Component {
    use Toast;

    public string $name = '';
    public string $email = '';
    public string $mobile = '';
    public string $password = '';
    public bool $can_login = true;
    public string $type = 'employee';
    public string $status = 'onboarding';

    // Address & Verification State
    public string $address_line_1 = '';
    public string $address_line_2 = '';
    public string $city = '';
    public string $state = '';
    public string $postal_code = '';
    public string $country = 'India';

    public string $bank_name = '';
    public string $account_holder_name = '';
    public string $account_number = '';
    public string $ifsc_code = '';
    public string $branch_name = '';

    public string $pan_number = '';
    public string $gst_number = '';
    public string $aadhar_number = '';
    public string $verification_status = 'to_be_verified';
    public string $verification_note = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access. Only administrators can create users.');
    }

    public function generateRandomPassword(int $length = 12): void
    {
        $uppers = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowers = 'abcdefghjkmnpqrstuvwxyz';
        $numbers = '23456789';
        $symbols = '!@#$%^&*()-_=+';

        $chars = [
            $uppers[random_int(0, strlen($uppers) - 1)],
            $lowers[random_int(0, strlen($lowers) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];

        $allPool = $uppers.$lowers.$numbers.$symbols;
        for ($i = 4; $i < $length; $i++) {
            $chars[] = $allPool[random_int(0, strlen($allPool) - 1)];
        }

        shuffle($chars);
        $this->password = implode('', $chars);
        $this->info("Generated strong password: {$this->password}");
    }

    public function createUser(): void
    {
        $allowedTypeValues = array_map(fn ($t) => $t->value, $this->availableUserTypes);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email',
            'mobile' => 'nullable|string|max:20',
            'type' => ['required', 'string', 'in:'.implode(',', $allowedTypeValues)],
            'status' => 'required|string|in:onboarding,active,inactive,suspended',
            'postal_code' => 'nullable|digits:6',
            'aadhar_number' => 'nullable|digits:12',
            'verification_status' => 'required|string|in:to_be_verified,verified,rejected',
        ];

        if ($this->can_login) {
            $rules['password'] = 'required|string|min:8';
        } else {
            $rules['password'] = 'nullable|string';
        }

        $this->validate($rules, [
            'postal_code.digits' => 'Postal code must be a 6 digit number.',
            'aadhar_number.digits' => 'Aadhar number must be a 12 digit number.',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'mobile' => $this->mobile ?: null,
            'password' => ($this->can_login && ! empty($this->password)) ? Hash::make($this->password) : null,
            'type' => UserRole::from($this->type),
            'status' => UserStatus::from($this->status),
            'can_login' => $this->can_login,
        ]);

        $user->assignRole($this->type);
        if ($this->type !== 'employee') {
            $user->assignRole('employee');
        }

        $hasDetailInfo = $this->address_line_1 || $this->address_line_2 || $this->city || $this->state
            || $this->postal_code || $this->bank_name || $this->account_holder_name || $this->account_number
            || $this->ifsc_code || $this->branch_name || $this->pan_number || $this->gst_number
            || $this->aadhar_number || $this->verification_note || $this->verification_status !== 'to_be_verified';

        if ($hasDetailInfo) {
            $detailData = [
                'address_line_1' => $this->address_line_1 ?: null,
                'address_line_2' => $this->address_line_2 ?: null,
                'city' => $this->city ?: null,
                'state' => $this->state ?: null,
                'postal_code' => $this->postal_code ?: null,
                'country' => $this->country ?: 'India',
                'bank_name' => $this->bank_name ?: null,
                'account_holder_name' => $this->account_holder_name ?: null,
                'account_number' => $this->account_number ?: null,
                'ifsc_code' => $this->ifsc_code ?: null,
                'branch_name' => $this->branch_name ?: null,
                'pan_number' => $this->pan_number ? strtoupper($this->pan_number) : null,
                'gst_number' => $this->gst_number ? strtoupper($this->gst_number) : null,
                'aadhar_number' => $this->aadhar_number ?: null,
                'verification_status' => VerificationStatus::from($this->verification_status),
                'verification_note' => $this->verification_note ?: null,
            ];

            if ($this->verification_status === 'verified') {
                $detailData['verified_at'] = now();
                $detailData['verified_by'] = auth()->id();
            }

            $user->detail()->create($detailData);
        }

        $this->success("User '{$user->name}' created successfully.");
        $this->redirect(route('users.show', $user->id), navigate: true);
    }

    #[Computed]
    public function availableUserTypes(): array
    {
        if (auth()->user()?->isSuperAdmin()) {
            return UserRole::cases();
        }

        // Regular Admins can create Admins, Employees, Customers, and Vendors (not Super Admins)
        return array_values(array_filter(
            UserRole::cases(),
            fn ($type) => $type !== UserRole::SuperAdmin
        ));
    }

    #[Computed]
    public function userTypesOptions(): array
    {
        return array_map(fn ($type) => ['id' => $type->value, 'name' => $type->label()], $this->availableUserTypes);
    }

    #[Computed]
    public function userStatusesOptions(): array
    {
        return array_map(fn ($status) => ['id' => $status->value, 'name' => $status->label()], UserStatus::cases());
    }

    #[Computed]
    public function verificationStatusOptions(): array
    {
        return array_map(fn ($status) => ['id' => $status->value, 'name' => $status->label()], VerificationStatus::cases());
    }

    #[Computed]
    public function indianStatesOptions(): array
    {
        return array_map(fn ($state) => ['id' => $state, 'name' => $state], IndianState::options());
    }

    public function getPreviewInitials(): string
    {
        $clean = trim($this->name);
        if (empty($clean)) {
            return 'NU';
        }

        $words = explode(' ', $clean);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1).substr(end($words), 0, 1));
        }

        return strtoupper(substr($clean, 0, 2));
    }

    #[Computed]
    public function selectedType(): ?UserRole
    {
        return UserRole::tryFrom($this->type);
    }

    #[Computed]
    public function selectedStatus(): ?UserStatus
    {
        return UserStatus::tryFrom($this->status);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Create New User" subtitle="Set up a new user account, login credentials, and profile information." separator>
        <x-slot:actions>
            <x-button label="Back to Users" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('users.index')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Create Form --}}
        <div class="lg:col-span-2">
            <x-card title="Profile Credentials & Account Type" subtitle="Configure primary account information and security settings." class="border border-neutral-200 dark:border-neutral-700">
                <x-form wire:submit="createUser">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input label="Full Name" wire:model.live.debounce.300ms="name" placeholder="e.g. Rahul Sharma" required />
                        <x-input label="Email Address (Optional)" type="email" wire:model.live.debounce.300ms="email" placeholder="e.g. rahul@nivaecotech.com" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <x-input label="Mobile Number (Optional)" type="tel" wire:model.live.debounce.300ms="mobile" placeholder="+91 9876543210" />
                        <x-select label="User Account Type" wire:model.live="type" :options="$this->userTypesOptions" />
                        <x-select label="Account Status" wire:model.live="status" :options="$this->userStatusesOptions" />
                    </div>

                    <!-- Login Permission & Password Configuration -->
                    <div class="border border-neutral-200 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50/50 dark:bg-neutral-800/30 space-y-3 mt-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="font-semibold text-sm cursor-pointer flex items-center gap-2">
                                    <input type="checkbox" wire:model.live="can_login" class="checkbox checkbox-primary checkbox-sm" />
                                    <span>Allow Portal Login</span>
                                </label>
                                <p class="text-xs text-gray-500 mt-0.5">Enable if this user should be granted login access to the portal.</p>
                            </div>
                            @if($can_login)
                                <button type="button" wire:click="generateRandomPassword" class="btn btn-xs btn-outline btn-secondary gap-1">
                                    <x-icon name="o-sparkles" class="w-3.5 h-3.5" />
                                    <span>Randomize Password</span>
                                </button>
                            @endif
                        </div>

                        @if($can_login)
                            <div class="space-y-2 pt-2 border-t border-neutral-200 dark:border-neutral-700">
                                <x-password 
                                    label="Initial Password" 
                                    wire:model="password" 
                                    placeholder="Enter initial password or randomize" 
                                    right 
                                    required 
                                />

                                @if($password)
                                    <div class="flex items-center justify-between text-xs bg-base-100 dark:bg-neutral-900 px-3 py-1.5 rounded border border-neutral-200 dark:border-neutral-700">
                                        <div class="flex items-center gap-2">
                                            <span class="text-gray-400 text-[11px]">Selected:</span>
                                            <span class="font-mono font-bold text-primary select-all">{{ $password }}</span>
                                        </div>
                                        <button type="button" x-data @click="navigator.clipboard.writeText('{{ addslashes($password) }}'); $wire.info('Password copied to clipboard!')" class="btn btn-ghost btn-xs text-gray-500 hover:text-primary gap-1">
                                            <x-icon name="o-clipboard-document" class="w-3.5 h-3.5" />
                                            <span>Copy</span>
                                        </button>
                                    </div>
                                @endif
                                <p class="text-[11px] text-gray-400">
                                    Minimum 8 characters. Strong password recommended (0-9, A-Z, a-z, symbols), but any password of choice is accepted.
                                </p>
                            </div>
                        @else
                            <div class="p-2.5 bg-warning/10 text-warning-content rounded text-xs flex items-center gap-2">
                                <x-icon name="o-information-circle" class="w-4 h-4 shrink-0 text-warning" />
                                <span>Login access is disabled. No password is required for this user.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Address Information (Optional) -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                                <x-icon name="o-map-pin" class="w-4 h-4 text-primary" /> Address Details
                            </h4>
                            <span class="text-[11px] text-gray-400 uppercase tracking-wider">Optional</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input label="Address Line 1" wire:model="address_line_1" placeholder="Street address, house number" />
                            <x-input label="Address Line 2" wire:model="address_line_2" placeholder="Apartment, suite, landmark" />
                            <x-input label="City" wire:model="city" placeholder="e.g. Ahmedabad" />
                            <x-select label="State" wire:model="state" :options="$this->indianStatesOptions" placeholder="Select State" />
                            <x-input label="Postal Code (6 Digits)" wire:model="postal_code" placeholder="e.g. 380001" maxlength="6" />
                            <x-input label="Country" wire:model="country" placeholder="India" />
                        </div>
                    </div>

                    <!-- Bank Information (Optional) -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                                <x-icon name="o-building-library" class="w-4 h-4 text-primary" /> Bank Details
                            </h4>
                            <span class="text-[11px] text-gray-400 uppercase tracking-wider">Optional</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input label="Bank Name" wire:model="bank_name" placeholder="Bank Name" />
                            <x-input label="Account Holder Name" wire:model="account_holder_name" placeholder="Account Holder Name" />
                            <x-input label="Account Number" wire:model="account_number" placeholder="Account Number" />
                            <x-input label="IFSC Code" wire:model="ifsc_code" placeholder="IFSC Code" class="uppercase" />
                            <div class="md:col-span-2">
                                <x-input label="Branch Name" wire:model="branch_name" placeholder="Branch Name" />
                            </div>
                        </div>
                    </div>

                    <!-- Tax & Identity Card Information (Optional) -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                                <x-icon name="o-document-text" class="w-4 h-4 text-primary" /> Tax (PAN & GST) & Aadhar Card
                            </h4>
                            <span class="text-[11px] text-gray-400 uppercase tracking-wider">Optional</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input label="PAN Card Number" wire:model="pan_number" placeholder="ABCDE1234F" class="uppercase" maxlength="10" />
                            <x-input label="GST Number" wire:model="gst_number" placeholder="22AAAAA0000A1Z5" class="uppercase" maxlength="15" />
                            <div class="md:col-span-2">
                                <x-input label="Aadhar Card Number (12 Digits)" wire:model="aadhar_number" placeholder="123456789012" maxlength="12" />
                            </div>
                        </div>
                    </div>

                    <!-- Verification Status -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                                <x-icon name="o-check-badge" class="w-4 h-4 text-primary" /> Verification Status
                            </h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-select label="Status" wire:model="verification_status" :options="$this->verificationStatusOptions" />
                            <x-input label="Verification / Rejection Note" wire:model="verification_note" placeholder="Notes or remarks" />
                        </div>
                    </div>

                    <x-slot:actions>
                        <x-button label="Cancel" :link="route('users.index')" wire:navigate />
                        <x-button label="Create User Account" class="btn-primary" type="submit" icon="o-check" spinner="createUser" />
                    </x-slot:actions>
                </x-form>
            </x-card>
        </div>

        {{-- Right: Live Preview & Guidance --}}
        <div class="space-y-6">
            <x-card title="Account Preview" subtitle="Live view of the account profile being created." class="border border-neutral-200 dark:border-neutral-700">
                <div class="flex flex-col items-center text-center space-y-3 pt-2">
                    <div class="avatar placeholder">
                        <div class="bg-primary/20 text-primary rounded-full w-16 text-xl font-bold border border-primary/30">
                            <span>{{ $this->getPreviewInitials() }}</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-base-content">
                            {{ $name ? $name : 'New User Name' }}
                        </h3>
                        <div class="flex items-center justify-center gap-1.5 mt-1 flex-wrap">
                            <span class="badge {{ $this->selectedType?->badgeColor() ?? 'badge-ghost' }} badge-sm font-bold">
                                {{ $this->selectedType?->label() ?? 'Employee' }}
                            </span>
                            <span class="badge {{ $this->selectedStatus?->badgeColor() ?? 'badge-info' }} badge-sm font-semibold">
                                {{ $this->selectedStatus?->label() ?? 'Onboarding' }}
                            </span>
                        </div>
                        @if($email)
                            <p class="text-xs text-gray-500 font-mono mt-2">{{ $email }}</p>
                        @endif
                        @if($mobile)
                            <p class="text-xs text-gray-500 font-mono mt-0.5 flex items-center justify-center gap-1">
                                <x-icon name="o-phone" class="w-3 h-3 text-gray-400" />
                                {{ $mobile }}
                            </p>
                        @endif
                    </div>
                    <div class="w-full border-t border-neutral-200 dark:border-neutral-700 pt-3">
                        @if($can_login)
                            <div class="badge badge-success badge-sm gap-1 font-semibold">
                                <x-icon name="o-check" class="w-3 h-3" /> Portal Login Allowed
                            </div>
                        @else
                            <div class="badge badge-error badge-sm gap-1 font-semibold">
                                <x-icon name="o-no-symbol" class="w-3 h-3" /> Portal Login Inactive
                            </div>
                        @endif
                    </div>
                </div>
            </x-card>

            <x-card title="Account Security Notice" class="border border-neutral-200 dark:border-neutral-700 bg-neutral-50/50 dark:bg-neutral-800/30">
                <div class="space-y-3 text-xs text-gray-500">
                    <div class="flex items-start gap-2">
                        <x-icon name="o-shield-check" class="w-4 h-4 text-primary shrink-0 mt-0.5" />
                        <div>
                            <strong class="text-base-content block">Admin Control</strong>
                            Only authorized administrators can register and configure portal users.
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <x-icon name="o-key" class="w-4 h-4 text-secondary shrink-0 mt-0.5" />
                        <div>
                            <strong class="text-base-content block">Password Security</strong>
                            Use the randomizer to generate strong, cryptographically secure passwords for users.
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <x-icon name="o-identification" class="w-4 h-4 text-accent shrink-0 mt-0.5" />
                        <div>
                            <strong class="text-base-content block">Slugs & Profile</strong>
                            A unique username slug is automatically generated from the user's name upon creation.
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
