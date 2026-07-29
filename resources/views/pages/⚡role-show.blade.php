<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Role Details')] class extends Component {
    use Toast;

    public Role $role;

    // Edit Modal State
    public bool $editModal = false;
    public string $roleName = '';
    public string $roleDescription = '';
    public ?int $roleDepartmentId = null;
    public ?int $parentRoleId = null;

    // Add Sub-Seat / Sub-Role State
    public bool $addSubSeatModal = false;
    public string $subSeatName = '';
    public string $subSeatDescription = '';
    public ?int $subSeatDepartmentId = null;

    // Assign User State
    public bool $assignUserModal = false;
    public ?int $assignUserId = null;

    public function mount(Role $role): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');
        $this->role = $role->load(['department', 'parent', 'children', 'users']);
    }

    public function openEditModal(): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role cannot be edited.');
            return;
        }

        $this->roleName = $this->role->name;
        $this->roleDescription = $this->role->description ?? '';
        $this->roleDepartmentId = $this->role->department_id;
        $this->parentRoleId = $this->role->parent_role_id;
        $this->editModal = true;
    }

    public function saveRole(): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role cannot be edited.');
            return;
        }

        $this->validate([
            'roleName' => 'required|string|max:255',
            'roleDescription' => 'nullable|string',
            'roleDepartmentId' => 'nullable|exists:departments,id',
            'parentRoleId' => 'nullable|exists:roles,id',
        ]);

        if ($this->parentRoleId && $this->role->id === $this->parentRoleId) {
            $this->error('A role cannot report to itself.');
            return;
        }

        $this->role->update([
            'name' => $this->roleName,
            'description' => $this->roleDescription ?: null,
            'department_id' => $this->roleDepartmentId ?: null,
            'parent_role_id' => $this->parentRoleId ?: null,
        ]);

        $this->role->refresh()->load(['department', 'parent', 'children', 'users']);
        $this->editModal = false;
        $this->success('Role updated successfully.');
    }

    public function openAddSubSeatModal(): void
    {
        $this->subSeatName = '';
        $this->subSeatDescription = '';
        $this->subSeatDepartmentId = $this->role->department_id;
        $this->addSubSeatModal = true;
    }

    public function saveSubSeat(): void
    {
        $this->validate([
            'subSeatName' => 'required|string|max:255',
            'subSeatDescription' => 'nullable|string',
            'subSeatDepartmentId' => 'nullable|exists:departments,id',
        ]);

        $slug = Str::slug($this->subSeatName);
        if (Role::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . rand(10, 99);
        }

        Role::create([
            'name' => $this->subSeatName,
            'slug' => $slug,
            'description' => $this->subSeatDescription ?: null,
            'department_id' => $this->subSeatDepartmentId ?: null,
            'parent_role_id' => $this->role->id,
        ]);

        $this->role->refresh()->load(['department', 'parent', 'children', 'users']);
        $this->addSubSeatModal = false;
        $this->success("Sub-seat / child role '{$this->subSeatName}' created successfully.");
    }

    public function openAssignUserModal(): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role assignment cannot be modified here.');
            return;
        }

        $this->assignUserId = null;
        $this->assignUserModal = true;
    }

    public function assignUserToRole(): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role assignment cannot be modified here.');
            return;
        }

        $this->validate([
            'assignUserId' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($this->assignUserId);
        $user->assignRole($this->role);

        $this->role->refresh()->load(['department', 'parent', 'children', 'users']);
        $this->assignUserModal = false;
        $this->success("User '{$user->name}' assigned to role '{$this->role->name}'.");
    }

    public function detachUserFromRole(int $userId): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role assignment cannot be modified.');
            return;
        }

        $user = User::findOrFail($userId);
        $user->removeRole($this->role);

        $this->role->refresh()->load(['department', 'parent', 'children', 'users']);
        $this->success("User '{$user->name}' removed from role '{$this->role->name}'.");
    }

    public function deleteRole(): void
    {
        if ($this->role->slug === 'super-admin') {
            $this->error('Super Admin role cannot be deleted.');
            return;
        }

        if ($this->role->users()->count() > 0) {
            $this->error("Cannot delete role '{$this->role->name}' because it has assigned users.");
            return;
        }

        $name = $this->role->name;
        $this->role->delete();
        $this->success("Role '{$name}' deleted successfully.");
        $this->redirect(route('roles.index'), navigate: true);
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function rolesList(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::where('id', '!=', $this->role->id)->orderBy('name')->get();
    }

    #[Computed]
    public function unassignedUsers(): \Illuminate\Database\Eloquent\Collection
    {
        $assignedUserIds = $this->role->users->pluck('id')->toArray();
        return User::whereNotIn('id', $assignedUserIds)->orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->role->name }}" subtitle="Human Resource Organizational Hierarchy & Role Authority" separator>
        <x-slot:actions>
            <x-button label="Back to Roles" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('roles.index')" wire:navigate />
            <x-button label="Add Sub-Seat" icon="o-plus" class="btn-outline btn-primary btn-sm" wire:click="openAddSubSeatModal" />
            @if($this->role->slug !== 'super-admin' && $this->role->slug !== 'super-administrator')
                <x-button label="Assign Employee" icon="o-user-plus" class="btn-outline btn-secondary btn-sm" wire:click="openAssignUserModal" />
                <x-button label="Edit Role" icon="o-pencil" class="btn-outline btn-primary btn-sm" wire:click="openEditModal" />
                <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteRole" wire:confirm="Are you sure you want to delete role '{{ $this->role->name }}'? This action cannot be undone." />
            @endif
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Users in Role -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2 flex items-center justify-between">
                <span>Assigned Staff Members</span>
                <div class="flex items-center gap-2">
                    <span class="badge badge-primary badge-sm">{{ $this->role->users->count() }}</span>
                    @if($this->role->slug !== 'super-admin')
                        <x-button label="Assign Employee" icon="o-user-plus" class="btn-xs btn-outline btn-secondary" wire:click="openAssignUserModal" />
                    @endif
                </div>
            </h3>

            <div class="space-y-2 text-xs">
                @forelse($this->role->users as $u)
                    <div class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl hover:bg-base-200 transition">
                        <div>
                            <a href="{{ route('users.show', $u->id) }}" wire:navigate class="font-bold text-sm text-base-content hover:underline hover:text-primary block">
                                {{ $u->name }}
                            </a>
                            <span class="text-gray-400 block">{{ $u->email }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('users.show', $u->id) }}" wire:navigate class="text-xs text-primary font-semibold hover:underline">
                                View Profile &rarr;
                            </a>
                            @if($this->role->slug !== 'super-admin')
                                <button wire:click="detachUserFromRole({{ $u->id }})" wire:confirm="Remove employee '{{ $u->name }}' from role '{{ $this->role->name }}'?" class="btn btn-ghost btn-xs text-error" title="Remove employee from role">
                                    ❌ Remove
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic">No users currently assigned to this role.</p>
                @endforelse
            </div>
        </x-card>

        <!-- Hierarchy & Meta -->
        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Hierarchy Context</h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Department</span>
                    <span class="font-bold text-base-content">{{ $this->role->department?->name ?? 'Company-Wide' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Reports To (Parent Role)</span>
                    @if($this->role->parent)
                        <a href="{{ route('roles.show', $this->role->parent->id) }}" wire:navigate class="font-bold text-primary hover:underline">
                            {{ $this->role->parent->name }}
                        </a>
                    @else
                        <span class="font-bold text-base-content">Top-Level Role</span>
                    @endif
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-gray-400 uppercase font-semibold block">Direct Reporting Roles (Sub-Seats)</span>
                        <button wire:click="openAddSubSeatModal" class="text-xs text-primary hover:underline font-semibold">+ Add Sub-Seat</button>
                    </div>
                    @if($this->role->children->count() > 0)
                        <div class="space-y-1">
                            @foreach($this->role->children as $cr)
                                <a href="{{ route('roles.show', $cr->id) }}" wire:navigate class="badge badge-ghost badge-sm block truncate hover:badge-primary transition">
                                    🛡️ {{ $cr->name }}
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 italic text-[11px]">No direct sub-seats created.</p>
                    @endif
                </div>

                @if($this->role->description)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Description</span>
                        <p class="text-gray-600 dark:text-gray-300 mt-1">{{ $this->role->description }}</p>
                    </div>
                @endif
            </div>
        </x-card>
    </div>

    <!-- Edit Role Modal -->
    <x-modal wire:model="editModal" title="Edit HR Role" class="max-w-md">
        <div class="space-y-4">
            <x-input label="Role Title" wire:model="roleName" required />

            <div>
                <label class="block text-sm font-medium mb-1">Department</label>
                <select wire:model="roleDepartmentId" class="select select-bordered w-full text-sm">
                    <option value="">-- Company-Wide --</option>
                    @foreach($this->departmentsList as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Reports To (Parent Role)</label>
                <select wire:model="parentRoleId" class="select select-bordered w-full text-sm">
                    <option value="">-- No Parent Role --</option>
                    @foreach($this->rolesList as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>

            <x-textarea label="Description" wire:model="roleDescription" rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('editModal', false)" />
            <x-button label="Save Changes" class="btn-primary" wire:click="saveRole" />
        </x-slot:actions>
    </x-modal>

    <!-- Add Sub-Seat Modal -->
    <x-modal wire:model="addSubSeatModal" title="Add Sub-Seat / Sub-Role under {{ $this->role->name }}" class="max-w-md">
        <div class="space-y-4">
            <x-input label="Sub-Seat Title" wire:model="subSeatName" placeholder="e.g. Associate Solar Engineer" required />

            <div>
                <label class="block text-sm font-medium mb-1">Department</label>
                <select wire:model="subSeatDepartmentId" class="select select-bordered w-full text-sm">
                    <option value="">-- Company-Wide --</option>
                    @foreach($this->departmentsList as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <x-textarea label="Description" wire:model="subSeatDescription" placeholder="Brief summary of sub-seat responsibilities..." rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('addSubSeatModal', false)" />
            <x-button label="Create Sub-Seat" class="btn-primary" wire:click="saveSubSeat" />
        </x-slot:actions>
    </x-modal>

    <!-- Assign User Modal -->
    <x-modal wire:model="assignUserModal" title="Assign Employee to {{ $this->role->name }}" class="max-w-md">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Employee</label>
                <select wire:model="assignUserId" class="select select-bordered w-full text-sm">
                    <option value="">-- Select Employee --</option>
                    @foreach($this->unassignedUsers as $u)
                        <option value="{{ $u->id }}">👤 {{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignUserModal', false)" />
            <x-button label="Assign Employee" class="btn-primary" wire:click="assignUserToRole" />
        </x-slot:actions>
    </x-modal>
</div>
