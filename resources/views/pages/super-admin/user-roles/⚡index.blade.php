<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('User Role Assignments')] class extends Component {
    use Toast;

    public string $search = '';
    public ?int $selectedRoleId = null;
    public ?int $selectedDepartmentId = null;
    public bool $onlyAssignedRoles = false;

    // Modal state for assigning a user to a role
    public bool $assignModal = false;
    public ?int $assignRoleId = null;
    public ?int $assignUserId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access. Only administrators can manage user roles.');
    }

    public function openAssignModal(?int $roleId = null): void
    {
        $this->assignRoleId = $roleId;
        $this->assignUserId = null;
        $this->resetValidation();
        $this->assignModal = true;
    }

    public function assignRoleToUser(): void
    {
        $this->validate([
            'assignRoleId' => 'required|exists:roles,id',
            'assignUserId' => 'required|exists:users,id',
        ]);

        $role = Role::findOrFail($this->assignRoleId);
        $user = User::findOrFail($this->assignUserId);

        // Safeguard: Only Super Admins can assign the Super Admin role
        if ($this->isSuperAdminRole($role) && ! auth()->user()?->isSuperAdmin()) {
            $this->error('Only Super Administrators can assign the Super Administrator role.');

            return;
        }

        if ($user->hasRole($role)) {
            $this->warning("User '{$user->name}' already holds the '{$role->name}' role.");

            return;
        }

        $user->assignRole($role);

        $this->assignModal = false;
        $this->success("Successfully assigned '{$role->name}' role to {$user->name}.");
    }

    public function removeRoleFromUser(int $userId, int $roleId): void
    {
        $user = User::findOrFail($userId);
        $role = Role::findOrFail($roleId);

        // Safeguard: Super Admin role security
        if ($this->isSuperAdminRole($role)) {
            if (! auth()->user()?->isSuperAdmin()) {
                $this->error('Only Super Administrators can modify the Super Administrator role.');

                return;
            }

            // Prevent removing self as Super Admin
            if ($user->id === auth()->id()) {
                $this->error('You cannot remove the Super Administrator role from your own account.');

                return;
            }

            // Prevent removing the last Super Admin
            $superAdminCount = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super-administrator', 'super-admin'])->orWhere('name', 'Super Administrator'))->count();
            if ($superAdminCount <= 1) {
                $this->error('Cannot remove the last remaining Super Administrator in the system.');

                return;
            }
        }

        $user->removeRole($role);

        $this->success("Removed '{$role->name}' role from {$user->name}.");
    }

    protected function isSuperAdminRole(Role $role): bool
    {
        return in_array($role->slug, ['super-administrator', 'super-admin'], true)
            || in_array(strtolower($role->name), ['super administrator', 'super admin'], true);
    }

    #[Computed]
    public function departments()
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function allRolesList()
    {
        return Role::orderBy('name')->get();
    }

    #[Computed]
    public function eligibleUsersForSelectedRole()
    {
        if (! $this->assignRoleId) {
            return User::orderBy('name')->get();
        }

        $role = Role::find($this->assignRoleId);
        if (! $role) {
            return User::orderBy('name')->get();
        }

        // Return users who do NOT yet have this role
        return User::whereDoesntHave('roles', fn ($q) => $q->where('roles.id', $role->id))
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function groupedRoles()
    {
        $searchTerm = trim($this->search);

        return Role::query()
            ->with(['department', 'users' => function ($query) use ($searchTerm) {
                $query->with('roles')
                    ->when($searchTerm !== '', function ($q) use ($searchTerm) {
                        $q->where(function ($sub) use ($searchTerm) {
                            $sub->where('name', 'like', "%{$searchTerm}%")
                                ->orWhere('email', 'like', "%{$searchTerm}%")
                                ->orWhere('mobile', 'like', "%{$searchTerm}%");
                        });
                    })
                    ->orderBy('name');
            }])
            ->withCount('users')
            ->when($this->selectedRoleId, fn ($q) => $q->where('id', $this->selectedRoleId))
            ->when($this->selectedDepartmentId, fn ($q) => $q->where('department_id', $this->selectedDepartmentId))
            ->when($this->onlyAssignedRoles, fn ($q) => $q->has('users'))
            ->get()
            ->sortBy(function ($role) {
                // Priority ordering: Super Admin first, Admin, Employee, then others
                if (in_array($role->slug, ['super-administrator', 'super-admin'])) {
                    return 0;
                }
                if ($role->slug === 'admin') {
                    return 1;
                }
                if ($role->slug === 'employee') {
                    return 2;
                }
                if ($role->slug === 'customer') {
                    return 3;
                }
                if ($role->slug === 'vendor') {
                    return 4;
                }

                return 10;
            });
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total_roles' => Role::count(),
            'total_assignments' => DB::table('model_has_roles')->count(),
            'users_with_roles' => User::has('roles')->count(),
            'multi_role_users' => User::has('roles', '>', 1)->count(),
        ];
    }
}; ?>

<div class="w-full space-y-6">
    {{-- Header --}}
    <x-header title="User Role Management" subtitle="Manage and assign roles to users, grouped cleanly by role definitions." separator>
        <x-slot:actions>
            <x-button label="Assign User to Role" icon="o-user-plus" class="btn-primary shadow-sm" wire:click="openAssignModal()" />
        </x-slot:actions>
    </x-header>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">System Roles</p>
                    <p class="text-2xl font-black mt-1 text-base-content">{{ $this->stats['total_roles'] }}</p>
                </div>
                <div class="p-3 bg-primary/10 text-primary rounded-xl">
                    <x-icon name="o-shield-check" class="w-6 h-6" />
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Role Assignments</p>
                    <p class="text-2xl font-black mt-1 text-base-content">{{ $this->stats['total_assignments'] }}</p>
                </div>
                <div class="p-3 bg-secondary/10 text-secondary rounded-xl">
                    <x-icon name="o-user-group" class="w-6 h-6" />
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Staff With Roles</p>
                    <p class="text-2xl font-black mt-1 text-success">{{ $this->stats['users_with_roles'] }}</p>
                </div>
                <div class="p-3 bg-success/10 text-success rounded-xl">
                    <x-icon name="o-check-badge" class="w-6 h-6" />
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Multi-Role Staff</p>
                    <p class="text-2xl font-black mt-1 text-info">{{ $this->stats['multi_role_users'] }}</p>
                </div>
                <div class="p-3 bg-info/10 text-info rounded-xl">
                    <x-icon name="o-arrows-right-left" class="w-6 h-6" />
                </div>
            </div>
        </x-card>
    </div>

    {{-- Filter & Search Card --}}
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <div class="md:col-span-5">
                <x-input placeholder="Search users by name, email, or mobile..." wire:model.live.debounce.300ms="search" icon="o-magnifying-glass" clearable />
            </div>

            <div class="md:col-span-3">
                <select wire:model.live="selectedRoleId" class="select select-bordered w-full text-sm">
                    <option value="">🛡️ All Roles (Global)</option>
                    @foreach($this->allRolesList as $role)
                        <option value="{{ $role->id }}">{{ $role->name }} ({{ $role->users_count ?? $role->users()->count() }})</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select wire:model.live="selectedDepartmentId" class="select select-bordered w-full text-sm">
                    <option value="">🏢 All Departments</option>
                    @foreach($this->departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-center justify-end">
                <label class="label cursor-pointer gap-2">
                    <span class="label-text text-xs font-medium">Assigned Only</span>
                    <input type="checkbox" wire:model.live="onlyAssignedRoles" class="checkbox checkbox-sm checkbox-primary" />
                </label>
            </div>
        </div>
    </x-card>

    {{-- Roles Groups Container --}}
    <div class="space-y-6">
        @forelse($this->groupedRoles as $role)
            @php
                $isSuperAdmin = in_array($role->slug, ['super-administrator', 'super-admin']);
                $isAdmin = $role->slug === 'admin';
                $isEmployee = $role->slug === 'employee';
                $isCustomer = $role->slug === 'customer';
                $isVendor = $role->slug === 'vendor';

                $badgeClass = match(true) {
                    $isSuperAdmin => 'badge-error text-white font-bold',
                    $isAdmin => 'badge-warning text-neutral-900 font-bold',
                    $isEmployee => 'badge-primary font-bold',
                    $isCustomer => 'badge-info font-bold',
                    $isVendor => 'badge-accent font-bold',
                    default => 'badge-neutral',
                };

                $headerBgClass = match(true) {
                    $isSuperAdmin => 'bg-rose-500/10 border-rose-500/20 text-rose-600 dark:text-rose-400',
                    $isAdmin => 'bg-amber-500/10 border-amber-500/20 text-amber-600 dark:text-amber-400',
                    $isEmployee => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-600 dark:text-emerald-400',
                    $isCustomer => 'bg-sky-500/10 border-sky-500/20 text-sky-600 dark:text-sky-400',
                    $isVendor => 'bg-purple-500/10 border-purple-500/20 text-purple-600 dark:text-purple-400',
                    default => 'bg-base-200/60 border-base-300 text-base-content',
                };
            @endphp

            <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 overflow-hidden p-0" wire:key="role-group-{{ $role->id }}">
                {{-- Role Header --}}
                <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex flex-col md:flex-row md:items-center justify-between gap-3 {{ $headerBgClass }}">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-base-100 dark:bg-zinc-800 shadow-xs">
                            <x-icon name="o-shield-check" class="w-5 h-5" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-black text-base text-base-content">{{ $role->name }}</h3>
                                <span class="badge {{ $badgeClass }} badge-sm">{{ $role->users->count() }} {{ Str::plural('User', $role->users->count()) }}</span>
                                @if($role->department)
                                    <span class="badge badge-outline badge-xs text-xs font-medium">🏢 {{ $role->department->name }}</span>
                                @endif
                                @if($isSuperAdmin)
                                    <span class="badge badge-outline badge-error badge-xs font-semibold">Protected System Role</span>
                                @endif
                            </div>
                            @if($role->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-1">{{ $role->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <x-button label="Add User to Role" icon="o-plus" class="btn-sm btn-ghost bg-base-100/80 hover:bg-base-100 shadow-2xs text-xs font-semibold" wire:click="openAssignModal({{ $role->id }})" />
                    </div>
                </div>

                {{-- Role Members Grid --}}
                <div class="p-4 bg-base-100">
                    @if($role->users->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($role->users as $user)
                                <div class="flex items-center justify-between p-3 rounded-xl border border-neutral-200 dark:border-neutral-700/60 bg-base-200/30 dark:bg-zinc-800/30 hover:bg-base-200/70 transition group" wire:key="user-role-{{ $role->id }}-{{ $user->id }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="avatar placeholder">
                                            <div class="bg-primary/20 text-primary rounded-full w-10 text-xs font-bold border border-primary/30">
                                                <span>{{ $user->initials() }}</span>
                                            </div>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('users.show', $user->id) }}" wire:navigate class="text-xs font-bold text-base-content hover:text-primary transition truncate block">
                                                {{ $user->name }}
                                            </a>
                                            <p class="text-[11px] text-gray-500 font-mono truncate">{{ $user->email ?? 'No email provided' }}</p>
                                            <div class="flex items-center gap-1 mt-1 flex-wrap">
                                                <span class="badge {{ $user->status?->badgeColor() ?? 'badge-ghost' }} badge-xs text-[10px]">
                                                    {{ $user->status?->label() ?? 'Active' }}
                                                </span>
                                                @php
                                                    $otherRoles = $user->roles->reject(fn ($r) => $r->id === $role->id);
                                                @endphp
                                                @if($otherRoles->isNotEmpty())
                                                    <span class="text-[10px] text-gray-400" title="{{ $otherRoles->pluck('name')->join(', ') }}">
                                                        +{{ $otherRoles->count() }} other {{ Str::plural('role', $otherRoles->count()) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ps-2">
                                        <button type="button" 
                                            class="btn btn-circle btn-ghost btn-xs text-error/70 hover:text-error hover:bg-error/10 transition tooltip tooltip-left" 
                                            data-tip="Remove role"
                                            wire:click="removeRoleFromUser({{ $user->id }}, {{ $role->id }})"
                                            wire:confirm="Are you sure you want to remove the '{{ $role->name }}' role from {{ $user->name }}?">
                                            <x-icon name="o-trash" class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-400 dark:text-gray-500">
                            <p class="text-xs font-medium">
                                @if($search)
                                    No users matching "{{ $search }}" found in this role.
                                @else
                                    No users currently assigned to this role.
                                @endif
                            </p>
                            <x-button label="Assign First User" icon="o-plus" class="btn-xs btn-outline mt-2 text-xs" wire:click="openAssignModal({{ $role->id }})" />
                        </div>
                    @endif
                </div>
            </x-card>
        @empty
            <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 text-center py-12">
                <x-icon name="o-shield-exclamation" class="w-12 h-12 mx-auto text-gray-400 mb-2" />
                <h3 class="text-base font-bold text-base-content">No Roles Found</h3>
                <p class="text-xs text-gray-500 mt-1">Try adjusting your filters or search terms to see role groups.</p>
            </x-card>
        @endforelse
    </div>

    {{-- Assign User to Role Modal --}}
    <x-modal wire:model="assignModal" title="Assign Role to User">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                    Target Role <span class="text-error">*</span>
                </label>
                <select wire:model.live="assignRoleId" class="select select-bordered w-full">
                    <option value="">-- Select Role --</option>
                    @foreach($this->allRolesList as $r)
                        <option value="{{ $r->id }}">
                            🛡️ {{ $r->name }} {{ $r->department ? '('.$r->department->name.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('assignRoleId') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                    Select User <span class="text-error">*</span>
                </label>
                <select wire:model="assignUserId" class="select select-bordered w-full">
                    <option value="">-- Select User to Assign --</option>
                    @foreach($this->eligibleUsersForSelectedRole as $u)
                        <option value="{{ $u->id }}">
                            {{ $u->name }} {{ $u->email ? '('.$u->email.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('assignUserId') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="p-3 bg-info/10 text-info rounded-xl text-xs flex items-start gap-2">
                <x-icon name="o-information-circle" class="w-5 h-5 shrink-0" />
                <span>Assigning a role grants the user appropriate workspace permissions. The user will be able to switch between assigned roles from their sidebar.</span>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignModal', false)" />
            <x-button label="Assign Role" class="btn-primary" wire:click="assignRoleToUser" />
        </x-slot:actions>
    </x-modal>
</div>
