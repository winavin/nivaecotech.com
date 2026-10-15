<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Edit User')] class extends Component {
    use Toast;

    public User $user;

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

    // Position Assignment State
    public ?int $selectedPositionId = null;

    public function mount(User $user): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access. Only administrators can edit user profiles.');

        // Guard against non-Super Admins trying to edit Super Admin accounts
        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Only Super Administrators can edit Super Administrator accounts.');
        }

        $this->user = $user->load('positions.role', 'positions.department');
        $this->name = $user->name;
        $this->email = $user->email ?? '';
        $this->mobile = $user->mobile ?? '';
        $this->type = $user->type?->value ?? UserRole::Employee->value;
        $this->status = $user->status?->value ?? UserStatus::Onboarding->value;
        $this->can_login = $user->canLogin();

        $detail = $user->detail;
        $this->address_line_1 = $detail?->address_line_1 ?? '';
        $this->address_line_2 = $detail?->address_line_2 ?? '';
        $this->city = $detail?->city ?? '';
        $this->state = $detail?->state ?? '';
        $this->postal_code = $detail?->postal_code ?? '';
        $this->country = $detail?->country ?? 'India';

        $this->bank_name = $detail?->bank_name ?? '';
        $this->account_holder_name = $detail?->account_holder_name ?? '';
        $this->account_number = $detail?->account_number ?? '';
        $this->ifsc_code = $detail?->ifsc_code ?? '';
        $this->branch_name = $detail?->branch_name ?? '';

        $this->pan_number = $detail?->pan_number ?? '';
        $this->gst_number = $detail?->gst_number ?? '';
        $this->aadhar_number = $detail?->aadhar_number ?? '';
        $this->verification_status = $detail?->verification_status?->value ?? 'to_be_verified';
        $this->verification_note = $detail?->verification_note ?? '';
    }

    public function saveUser(): void
    {
        if ($this->user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Only Super Administrators can edit Super Administrator accounts.');
        }

        $allowedTypeValues = array_map(fn ($t) => $t->value, $this->availableUserTypes);

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,'.$this->user->id,
            'mobile' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'type' => ['required', 'string', 'in:'.implode(',', $allowedTypeValues)],
            'status' => 'required|string|in:onboarding,active,inactive,suspended',
            'postal_code' => 'nullable|digits:6',
            'aadhar_number' => 'nullable|digits:12',
            'verification_status' => 'required|string|in:to_be_verified,verified,rejected',
        ], [
            'postal_code.digits' => 'Postal code must be a 6 digit number.',
            'aadhar_number.digits' => 'Aadhar number must be a 12 digit number.',
        ]);

        $userData = [
            'name' => $this->name,
            'email' => $this->email ?: null,
            'mobile' => $this->mobile ?: null,
            'type' => UserRole::from($this->type),
            'status' => UserStatus::from($this->status),
            'can_login' => $this->can_login,
        ];

        if (! empty($this->password)) {
            $userData['password'] = Hash::make($this->password);
        }

        $this->user->forceFill($userData)->save();
        $this->user->assignRole($this->type);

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
            'verification_status' => \App\Enums\VerificationStatus::from($this->verification_status),
            'verification_note' => $this->verification_note ?: null,
        ];

        if ($this->verification_status === 'verified' && ! $this->user->detail?->verified_at) {
            $detailData['verified_at'] = now();
            $detailData['verified_by'] = auth()->id();
        }

        $this->user->detail()->updateOrCreate(['user_id' => $this->user->id], $detailData);

        $this->user->refresh();
        $this->password = '';
        $this->success("User '{$this->user->name}' updated successfully.");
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

    public function openAssignPositionModal(): void
    {
        if ($this->user->isSuperAdmin()) {
            $this->error("Position assignments for Super Administrator '{$this->user->name}' are protected.");

            return;
        }

        $this->selectedPositionId = null;
        $this->assignPositionModal = true;
    }

    public function assignPosition(): void
    {
        $this->validate([
            'selectedPositionId' => 'required|exists:positions,id',
        ]);

        $position = Position::findOrFail($this->selectedPositionId);

        if ($position->role?->slug === 'super-admin' || $position->role?->slug === 'super-administrator') {
            $this->error('The Super Administrator role position seat cannot be manually assigned.');

            return;
        }

        $this->user->assignPosition($position);
        $this->user->load('positions.role', 'positions.department');
        $this->assignPositionModal = false;
        $this->success("Assigned position '{$position->name}' to user '{$this->user->name}'.");
    }

    public function detachPosition(int $positionId): void
    {
        if ($this->user->isSuperAdmin()) {
            $this->error('Super Administrator position assignments cannot be removed.');

            return;
        }

        $position = Position::findOrFail($positionId);
        $this->user->removePosition($position);
        $this->user->load('positions.role', 'positions.department');
        $this->success("Removed position '{$position->name}' from user '{$this->user->name}'.");
    }

    #[Computed]
    public function availablePositions(): \Illuminate\Database\Eloquent\Collection
    {
        return Position::with(['role', 'department'])
            ->whereHas('role', fn ($q) => $q->whereNotIn('slug', ['super-admin', 'super-administrator']))
            ->get();
    }

    #[Computed]
    public function availableUserTypes(): array
    {
        if (auth()->user()?->isSuperAdmin()) {
            return UserRole::cases();
        }

        return array_values(array_filter(
            UserRole::cases(),
            fn ($type) => $type !== UserRole::SuperAdmin
        ));
    }

    #[Computed]
    public function userTypes(): array
    {
        return $this->availableUserTypes;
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
        return array_map(fn ($status) => ['id' => $status->value, 'name' => $status->label()], \App\Enums\VerificationStatus::cases());
    }

    #[Computed]
    public function indianStatesOptions(): array
    {
        return array_map(fn ($state) => ['id' => $state, 'name' => $state], \App\Enums\IndianState::options());
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Edit User — {{ $this->user->name }}" subtitle="Update profile credentials and account type." separator>
        <x-slot:actions>
            <x-button label="Back to Users" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('users.index')" wire:navigate />
        </x-slot:actions>
    </x-header>

    {{-- User Profile Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Edit Form --}}
        <div class="lg:col-span-2">
            <x-card title="Profile Credentials & Account Type" subtitle="Update user name, email, account type, and password." class="border border-neutral-200 dark:border-neutral-700">
                <x-form wire:submit="saveUser">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input label="Full Name" wire:model="name" placeholder="e.g. John Doe" />
                        <x-input label="Email Address (Optional)" type="email" wire:model="email" placeholder="john@example.com" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <x-input label="Mobile Number (Optional)" type="tel" wire:model="mobile" placeholder="+91 9876543210" />
                        <x-select label="User Account Type" wire:model="type" :options="$this->userTypesOptions" />
                        <x-select label="Account Status" wire:model="status" :options="$this->userStatusesOptions" />
                    </div>

                    <!-- Login Permission & Password Configuration -->
                    <div class="border border-neutral-200 dark:border-neutral-700 rounded-lg p-3 bg-neutral-50/50 dark:bg-neutral-800/30 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="font-semibold text-sm cursor-pointer flex items-center gap-2">
                                    <input type="checkbox" wire:model.live="can_login" class="checkbox checkbox-primary checkbox-sm" />
                                    <span>Allow Portal Login</span>
                                </label>
                                <p class="text-xs text-gray-500 mt-0.5">Control whether this user can log into the system portal.</p>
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
                                    label="New Password (leave blank to keep current)" 
                                    wire:model="password" 
                                    placeholder="Enter new password or click randomize" 
                                    right 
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
                                    Leave blank to keep existing password. Strong password recommended (0-9, A-Z, a-z, symbols), but any password of choice is accepted.
                                </p>
                            </div>
                        @else
                            <div class="p-2 bg-warning/10 text-warning-content rounded text-xs flex items-center gap-2">
                                <x-icon name="o-information-circle" class="w-4 h-4 shrink-0 text-warning" />
                                <span>Login access is currently disabled for this user.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Address Information -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-4 space-y-4">
                        <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                            <x-icon name="o-map-pin" class="w-4 h-4 text-primary" /> Address Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input label="Address Line 1" wire:model="address_line_1" placeholder="Street address, house number" />
                            <x-input label="Address Line 2" wire:model="address_line_2" placeholder="Apartment, suite, landmark" />
                            <x-input label="City" wire:model="city" placeholder="e.g. Ahmedabad" />
                            <x-select label="State" wire:model="state" :options="$this->indianStatesOptions" placeholder="Select State" />
                            <x-input label="Postal Code (6 Digits)" wire:model="postal_code" placeholder="e.g. 380001" maxlength="6" />
                            <x-input label="Country" wire:model="country" placeholder="India" />
                        </div>
                    </div>

                    <!-- Bank Information -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-4 space-y-4">
                        <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                            <x-icon name="o-building-library" class="w-4 h-4 text-primary" /> Bank Details
                        </h4>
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

                    <!-- Tax (PAN & GST) & Aadhar Card Information -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-4 space-y-4">
                        <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                            <x-icon name="o-document-text" class="w-4 h-4 text-primary" /> Tax (PAN & GST) & Aadhar Card
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input label="PAN Card Number" wire:model="pan_number" placeholder="ABCDE1234F" class="uppercase" maxlength="10" />
                            <x-input label="GST Number (Optional)" wire:model="gst_number" placeholder="22AAAAA0000A1Z5" class="uppercase" maxlength="15" />
                            <div class="md:col-span-2">
                                <x-input label="Aadhar Card Number (12 Digits)" wire:model="aadhar_number" placeholder="123456789012" maxlength="12" />
                            </div>
                        </div>
                    </div>

                    <!-- Verification Status -->
                    <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 mt-4 space-y-4">
                        <h4 class="font-bold text-sm text-base-content flex items-center gap-1.5">
                            <x-icon name="o-check-badge" class="w-4 h-4 text-primary" /> Verification Status
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-select label="Status" wire:model="verification_status" :options="$this->verificationStatusOptions" />
                            <x-input label="Rejection Note / Feedback" wire:model="verification_note" placeholder="Reason for rejection (if applicable)" />
                        </div>
                    </div>

                    <x-slot:actions>
                        <x-button label="Save Changes" class="btn-primary" type="submit" icon="o-check" spinner="saveUser" />
                    </x-slot:actions>
                </x-form>
            </x-card>

            {{-- Position Assignments Card --}}
            <x-card title="Assigned Position Seats" subtitle="Manage position seats assigned to this user." class="mt-6 border border-neutral-200 dark:border-neutral-700">
                <x-slot:menu>
                    @if(!$this->user->isSuperAdmin())
                        <x-button label="Assign Position" icon="o-plus" class="btn-primary btn-xs" wire:click="openAssignPositionModal" />
                    @endif
                </x-slot:menu>

                <div class="overflow-x-auto">
                    <table class="table table-hover w-full text-xs">
                        <thead>
                            <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                                <th>Position</th>
                                <th>Department</th>
                                <th>Role</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @forelse($this->user->positions as $pos)
                                <tr>
                                    <td class="font-bold text-base-content">{{ $pos->title ?? $pos->name }}</td>
                                    <td>{{ $pos->department?->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-primary badge-sm font-semibold">{{ $pos->role?->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-right">
                                        @if(!$this->user->isSuperAdmin())
                                            <button wire:click="detachPosition({{ $pos->id }})" wire:confirm="Remove position '{{ $pos->title ?? $pos->name }}' from user?" class="btn btn-ghost btn-xs text-error">
                                                <x-icon name="o-trash" class="w-4 h-4" />
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-6 text-gray-400 italic">
                                        No position seats assigned to this user.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        {{-- Right: User Info Summary --}}
        <div class="space-y-4">
            <x-card class="border border-neutral-200 dark:border-neutral-700">
                <div class="flex flex-col items-center text-center space-y-3">
                    <div class="avatar placeholder">
                        <div class="bg-neutral-800 text-neutral-content rounded-full w-16 text-xl font-semibold">
                            <span>{{ $this->user->initials() }}</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-base-content flex items-center justify-center gap-1.5">
                            {{ $this->user->name }}
                        </h3>
                        <span class="badge {{ $this->user->type?->badgeColor() ?? 'badge-ghost' }} badge-sm font-bold mt-1">
                            {{ $this->user->type?->label() ?? 'Standard User' }}
                        </span>
                        @if($this->user->email)
                            <p class="text-xs text-gray-500 font-mono mt-1">{{ $this->user->email }}</p>
                        @endif
                        @if($this->user->mobile)
                            <p class="text-xs text-gray-500 font-mono mt-0.5 flex items-center justify-center gap-1">
                                <x-icon name="o-phone" class="w-3 h-3 text-gray-400" />
                                {{ $this->user->mobile }}
                            </p>
                        @endif
                    </div>
                    <div class="text-xs text-gray-400">
                        Joined {{ $this->user->created_at?->format('M d, Y') ?? 'N/A' }}
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Assign Position Modal -->
    <x-modal wire:model="assignPositionModal" title="Assign Position Seat to User" class="max-w-md">
        <x-form wire:submit="assignPosition">
            <x-select label="Select Position Seat" wire:model="selectedPositionId" :options="$this->availablePositions" placeholder="-- Select Position --" />

            <x-slot:actions>
                <x-button label="Cancel" wire:click="$set('assignPositionModal', false)" />
                <x-button label="Assign Position" class="btn-primary" type="submit" spinner="assignPosition" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
