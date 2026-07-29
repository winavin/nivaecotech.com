<?php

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
    public string $password = '';

    // Position Assignment State
    public bool $assignPositionModal = false;
    public ?int $selectedPositionId = null;

    public function mount(User $user): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage users.');

        $this->user = $user->load('positions.role', 'positions.department');
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function saveUser(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$this->user->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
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
}; ?>

<div class="w-full space-y-6">
    <x-header title="Edit User — {{ $this->user->name }}" subtitle="Update profile credentials and manage position seat assignments." separator>
        <x-slot:actions>
            <x-button label="Back to Users" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('users.index')" wire:navigate />
        </x-slot:actions>
    </x-header>

    {{-- User Profile Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Edit Form --}}
        <div class="lg:col-span-2">
            <x-card title="Profile Credentials" subtitle="Update user name, email, and password." class="border border-neutral-200 dark:border-neutral-700">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input label="Full Name" wire:model="name" placeholder="e.g. John Doe" required />
                        <x-input label="Email Address" type="email" wire:model="email" placeholder="john@example.com" required />
                    </div>

                    <x-input label="New Password (leave blank to keep current)" type="password" wire:model="password" placeholder="••••••••" />
                </div>

                <x-slot:actions>
                    <x-button label="Save Changes" class="btn-primary" wire:click="saveUser" icon="o-check" />
                </x-slot:actions>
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
                            @if($this->user->isSuperAdmin())
                                <span class="badge badge-warning badge-xs font-semibold">Super Administrator</span>
                            @endif
                        </h3>
                        <p class="text-xs text-gray-500 font-mono">{{ $this->user->email }}</p>
                    </div>
                    <div class="text-xs text-gray-400">
                        Joined {{ $this->user->created_at?->format('M d, Y') ?? 'N/A' }}
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    {{-- Position Seats Section --}}
    <x-card title="Position Seats" subtitle="Manage organizational position seat assignments for this user." class="border border-neutral-200 dark:border-neutral-700">
        <x-slot:actions>
            @if(!$this->user->isSuperAdmin())
                <x-button label="Assign Position" icon="o-plus" class="btn-primary btn-sm" wire:click="openAssignPositionModal" />
            @endif
        </x-slot:actions>

        @if($this->user->positions->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($this->user->positions as $pos)
                    <div class="bg-neutral-50 dark:bg-neutral-800/60 p-3 rounded-lg border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-sm text-base-content">{{ $pos->name }}</p>
                            <p class="text-xs text-gray-500">Role: {{ $pos->role->name }}</p>
                            @if($pos->department)
                                <p class="text-[11px] text-gray-400">Department: {{ $pos->department->name }}</p>
                            @else
                                <p class="text-[11px] text-gray-400">Global</p>
                            @endif
                        </div>
                        @if(!$this->user->isSuperAdmin())
                            <x-button icon="o-x-mark" class="btn-xs btn-ghost text-error" wire:click="detachPosition({{ $pos->id }})" wire:confirm="Remove position '{{ $pos->name }}' from this user?" />
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <x-icon name="o-briefcase" class="w-10 h-10 mx-auto mb-2 text-gray-400" />
                <p class="text-sm font-medium">No position seats assigned.</p>
                <p class="text-xs text-gray-400 mt-1">Use the "Assign Position" button above to add one.</p>
            </div>
        @endif
    </x-card>

    {{-- Assign Position Modal --}}
    <x-modal wire:model="assignPositionModal" title="Assign Position Seat to User">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Position Seat</label>
                <select wire:model="selectedPositionId" class="select select-bordered w-full" required>
                    <option value="">-- Select Position Seat --</option>
                    @foreach($this->availablePositions as $pos)
                        <option value="{{ $pos->id }}">
                            {{ $pos->name }} — Role: {{ $pos->role->name }} {{ $pos->department ? '(Department: '.$pos->department->name.')' : '(Global)' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignPositionModal', false)" />
            <x-button label="Assign Seat" class="btn-primary" wire:click="assignPosition" />
        </x-slot:actions>
    </x-modal>
</div>
