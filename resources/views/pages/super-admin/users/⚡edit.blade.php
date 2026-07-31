<?php

use App\Enums\UserType;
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
    public string $type = 'employee';

    // Position Assignment State
    public bool $assignPositionModal = false;
    public ?int $selectedPositionId = null;

    public function mount(User $user): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage users.');

        $this->user = $user->load('positions.role', 'positions.department');
        $this->name = $user->name;
        $this->email = $user->email ?? '';
        $this->mobile = $user->mobile ?? '';
        $this->type = $user->type?->value ?? UserType::Employee->value;
    }

    public function saveUser(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,'.$this->user->id,
            'mobile' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'type' => 'required|string|in:super_admin,admin,employee,customer,vendor',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email ?: null,
            'mobile' => $this->mobile ?: null,
            'type' => UserType::from($this->type),
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);
        $this->user->refresh();
        $this->password = '';
        $this->success("User '{$this->user->name}' updated successfully.");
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
    public function userTypes(): array
    {
        return UserType::cases();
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
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input label="Full Name" wire:model="name" placeholder="e.g. John Doe" required />
                        <x-input label="Email Address (Optional)" type="email" wire:model="email" placeholder="john@example.com" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input label="Mobile Number (Optional)" type="tel" wire:model="mobile" placeholder="+91 9876543210" />
                        <div>
                            <label class="block text-sm font-medium mb-1">User Account Type</label>
                            <select wire:model="type" class="select select-bordered w-full text-sm">
                                @foreach($this->userTypes as $typeOption)
                                    <option value="{{ $typeOption->value }}">{{ $typeOption->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-input label="New Password (leave blank to keep current)" type="password" wire:model="password" placeholder="••••••••" />
                </div>

                <x-slot:actions>
                    <x-button label="Save Changes" class="btn-primary" wire:click="saveUser" icon="o-check" />
                </x-slot:actions>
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
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Position Seat</label>
                <select wire:model="selectedPositionId" class="select select-bordered w-full text-sm">
                    <option value="">-- Select Position --</option>
                    @foreach($this->availablePositions as $pos)
                        <option value="{{ $pos->id }}">{{ $pos->title ?? $pos->name }} ({{ $pos->department?->name ?? 'Global' }} - {{ $pos->role?->name ?? 'No Role' }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignPositionModal', false)" />
            <x-button label="Assign Position" class="btn-primary" wire:click="assignPosition" />
        </x-slot:actions>
    </x-modal>
</div>
