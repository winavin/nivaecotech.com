<?php

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Models\Role;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Users Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // Role Assignment Modal State
    public bool $assignRoleModal = false;
    public ?int $assignTargetUserId = null;
    public ?int $assignRoleId = null;
    public ?int $selectedRoleId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access. Only administrators can manage users.');
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === auth()->id()) {
            $this->error('You cannot delete your own user account.');

            return;
        }

        $user = User::findOrFail($userId);

        if ($user->isSuperAdmin()) {
            $this->error("Super Admin user '{$user->name}' cannot be deleted.");

            return;
        }

        $userName = $user->name;
        $user->delete();

        $this->success("User '{$userName}' deleted successfully.");
    }

    public function openAssignRoleModal(int $userId): void
    {
        $user = User::findOrFail($userId);

        if ($user->isSuperAdmin()) {
            $this->error("Role assignments for Super Admin '{$user->name}' are protected.");

            return;
        }

        $this->assignTargetUserId = $user->id;
        $this->assignRoleId = null;
        $this->selectedRoleId = null;
        $this->assignRoleModal = true;
    }

    public function assignRoleToUser(): void
    {
        $roleId = $this->selectedRoleId ?: $this->assignRoleId;

        if (! $roleId) {
            $this->error('Please select a role.');

            return;
        }

        $user = User::findOrFail($this->assignTargetUserId);
        $role = Role::findOrFail($roleId);

        if ($user->isSuperAdmin()) {
            $this->error('Super Admin roles cannot be modified.');

            return;
        }

        $user->assignRole($role);

        $this->assignRoleModal = false;
        $this->success("Assigned role '{$role->name}' to user '{$user->name}'.");
    }

    public function assignRole(): void
    {
        $this->assignRoleToUser();
    }

    public function detachRole(int $userId, int $roleId): void
    {
        $user = User::findOrFail($userId);

        if ($user->isSuperAdmin()) {
            $this->error('Super Admin roles cannot be modified.');

            return;
        }

        $role = Role::findOrFail($roleId);
        $user->removeRole($role);

        $this->success("Removed role '{$role->name}' from user '{$user->name}'.");
    }


    #[Computed]
    public function users()
    {
        return User::query()
            ->with(['roles'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%')
                    ->orWhere('mobile', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function rolesList(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::orderBy('name')->get();
    }

    #[Computed]
    public function userTypes(): array
    {
        return UserType::cases();
    }

    #[Computed]
    public function userStatuses(): array
    {
        return UserStatus::cases();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Users Management" subtitle="Manage user accounts, set account types, and assign roles." separator>
        <x-slot:actions>
            <x-button label="New User" icon="o-user-plus" class="btn-primary" :link="route('users.create')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <!-- Search Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-96">
                <x-input type="search" name="search_query" icon="o-magnifying-glass" placeholder="Search users by name, email, or mobile..." wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
            <div class="text-xs text-gray-500">
                Total Users: <strong class="text-primary">{{ $this->users->total() }}</strong>
            </div>
        </div>
    </x-card>

    <!-- Users Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>User & Contact</th>
                        <th>Assigned HR Roles</th>
                        <th>Account Type</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->users as $user)
                        <tr class="hover:bg-base-200/50 transition">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar placeholder">
                                        <div class="bg-neutral text-neutral-content rounded-full w-8 font-semibold">
                                            <span>{{ $user->initials() }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ route('users.show', $user->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                            {{ $user->name }}
                                        </a>
                                        @if($user->email)
                                             <span class="text-gray-400 font-mono text-[11px] block">{{ $user->email }}</span>
                                        @endif
                                        @if($user->mobile)
                                            <span class="text-gray-400 font-mono text-[11px] block flex items-center gap-1">
                                                <x-icon name="o-phone" class="w-3 h-3 text-gray-400" />
                                                {{ $user->mobile }}
                                            </span>
                                        @endif
                                        @if(!$user->email && !$user->mobile)
                                            <span class="text-gray-400 italic text-[11px] block">No Contact Information</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1 flex-wrap">
                                    @forelse($user->roles as $role)
                                        <span class="badge badge-primary badge-sm font-semibold">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-gray-400 italic text-[11px]">No Roles Assigned</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $user->type?->badgeColor() ?? 'badge-ghost' }} badge-sm font-bold">
                                    {{ $user->type?->label() ?? 'Standard User' }}
                                </span>
                            </td>
                            <td>
                                <div class="space-y-1">
                                    <span class="badge {{ $user->status?->badgeColor() ?? 'badge-info' }} badge-sm font-semibold">
                                        {{ $user->status?->label() ?? 'Onboarding' }}
                                    </span>
                                    <div>
                                        @if($user->canLogin())
                                            <span class="badge badge-success badge-xs font-semibold gap-1 text-[10px]" title="Portal login access enabled">
                                                <x-icon name="o-check" class="w-2.5 h-2.5" /> Login Active
                                            </span>
                                        @else
                                            <span class="badge badge-error badge-xs font-semibold gap-1 text-[10px]" title="Portal login access disabled">
                                                <x-icon name="o-no-symbol" class="w-2.5 h-2.5" /> Inactive Login
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-right space-x-1">
                                @if(!$user->isSuperAdmin() || auth()->user()?->isSuperAdmin())
                                    <a href="{{ route('users.edit', $user->id) }}" wire:navigate class="btn btn-ghost btn-xs text-info" title="Edit User">
                                        <x-icon name="o-pencil-square" class="w-4 h-4" />
                                    </a>
                                @endif
                                @if(!$user->isSuperAdmin() && $user->id !== auth()->id())
                                    <button wire:click="deleteUser({{ $user->id }})" wire:confirm="Are you sure you want to delete this user?" class="btn btn-ghost btn-xs text-error" title="Delete User">
                                        <x-icon name="o-trash" class="w-4 h-4" />
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-500">
                                <x-icon name="o-user" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No users found</p>
                                <p class="text-xs text-gray-400 mt-1">Get started by adding your first user account.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->users->links() }}
    </div>


    <!-- Assign Role Modal -->
    <x-modal wire:model="assignRoleModal" title="Assign Role to User" class="max-w-md">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Human Resource Role</label>
                <select wire:model="assignRoleId" class="select select-bordered w-full text-sm">
                    <option value="">-- Select Role --</option>
                    @foreach($this->rolesList as $role)
                        <option value="{{ $role->id }}">{{ $role->name }} (Department: {{ $role->department?->name ?? 'Global' }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignRoleModal', false)" />
            <x-button label="Assign Role" class="btn-primary" wire:click="assignRoleToUser" />
        </x-slot:actions>
    </x-modal>
</div>