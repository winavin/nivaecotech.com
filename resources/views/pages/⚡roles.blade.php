<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Human Resource Roles & Hierarchy')] class extends Component {
    use Toast, WithPagination;

    public ?int $selectedDepartmentId = null;

    public function updatedSelectedDepartmentId(): void
    {
        $this->resetPage();
    }

    // Role Form State
    public bool $roleModal = false;
    public ?int $editingRoleId = null;
    public string $roleName = '';
    public string $roleDescription = '';
    public ?int $roleDepartmentId = null;
    public ?int $parentRoleId = null;

    // Assign User Form State
    public bool $assignUserModal = false;
    public ?int $assignRoleId = null;
    public ?int $assignUserId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Administrators can manage Human Resource roles.');
    }

    public function openCreateRoleModal(): void
    {
        $this->resetRoleForm();
        $this->roleDepartmentId = $this->selectedDepartmentId;
        $this->roleModal = true;
    }

    public function openEditRoleModal(int $roleId): void
    {
        $this->resetRoleForm();
        $role = Role::findOrFail($roleId);

        if ($role->slug === 'super-admin' || $role->slug === 'super-administrator') {
            $this->error('The Super Administrator role cannot be edited.');

            return;
        }

        $this->editingRoleId = $role->id;
        $this->roleName = $role->name;
        $this->roleDescription = $role->description ?? '';
        $this->roleDepartmentId = $role->department_id;
        $this->parentRoleId = $role->parent_role_id;
        $this->roleModal = true;
    }

    public function saveRole(): void
    {
        if ($this->editingRoleId) {
            $existingRole = Role::find($this->editingRoleId);
            if ($existingRole && ($existingRole->slug === 'super-admin' || $existingRole->slug === 'super-administrator')) {
                $this->error('The Super Administrator role cannot be edited.');

                return;
            }
        }

        $this->validate([
            'roleName' => 'required|string|max:255',
            'roleDescription' => 'nullable|string',
            'roleDepartmentId' => 'nullable|exists:departments,id',
            'parentRoleId' => 'nullable|exists:roles,id',
        ]);

        if ($this->parentRoleId && $this->editingRoleId === $this->parentRoleId) {
            $this->error('A role cannot report to itself.');

            return;
        }

        $roleSlug = Str::slug($this->roleName);

        if ($roleSlug === 'super-admin' && (! $this->editingRoleId || Role::find($this->editingRoleId)?->slug !== 'super-admin')) {
            $this->error('The super-admin name is reserved for system default role.');

            return;
        }

        // Ensure unique slug
        $slugCheck = Role::where('slug', $roleSlug)->where('id', '!=', $this->editingRoleId)->exists();
        if ($slugCheck) {
            $roleSlug = $roleSlug.'-'.rand(10, 99);
        }

        Role::updateOrCreate(
            ['id' => $this->editingRoleId],
            [
                'name' => $this->roleName,
                'slug' => $roleSlug,
                'description' => $this->roleDescription,
                'department_id' => $this->roleDepartmentId ?: null,
                'parent_role_id' => $this->parentRoleId ?: null,
            ]
        );

        $this->roleModal = false;
        $this->success($this->editingRoleId ? 'Role updated successfully.' : 'Role created successfully.');
        $this->resetRoleForm();
    }

    public function deleteRole(int $roleId): void
    {
        $role = Role::findOrFail($roleId);

        if ($role->slug === 'super-admin') {
            $this->error('The Super Admin role cannot be deleted.');

            return;
        }

        $role->delete();

        $this->success("Role '{$role->name}' deleted successfully.");
    }

    private function resetRoleForm(): void
    {
        $this->editingRoleId = null;
        $this->roleName = '';
        $this->roleDescription = '';
        $this->roleDepartmentId = null;
        $this->parentRoleId = null;
        $this->resetValidation();
    }

    public function openAssignUserModal(int $roleId): void
    {
        $role = Role::findOrFail($roleId);

        if ($role->slug === 'super-admin') {
            $this->error('The Super Admin role assignment cannot be modified here.');

            return;
        }

        $this->assignRoleId = $roleId;
        $this->assignUserId = null;
        $this->assignUserModal = true;
    }

    public function assignUserToRole(): void
    {
        $this->validate([
            'assignRoleId' => 'required|exists:roles,id',
            'assignUserId' => 'required|exists:users,id',
        ]);

        $role = Role::findOrFail($this->assignRoleId);

        if ($role->slug === 'super-admin') {
            $this->error('The Super Admin role cannot be assigned manually.');

            return;
        }

        $user = User::findOrFail($this->assignUserId);
        $user->assignRole($role);

        $this->assignUserModal = false;
        $this->success("User '{$user->name}' assigned to role '{$role->name}'.");
    }

    public function detachUserFromRole(int $roleId, int $userId): void
    {
        $role = Role::findOrFail($roleId);

        if ($role->slug === 'super-admin') {
            $this->error('Super Admin assignment cannot be modified.');

            return;
        }

        $user = User::findOrFail($userId);
        $user->removeRole($role);

        $this->success("User '{$user->name}' removed from role '{$role->name}'.");
    }

    #[Computed]
    public function departments(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function roles()
    {
        return Role::query()
            ->with(['department', 'parent', 'children', 'users'])
            ->when($this->selectedDepartmentId, fn ($q) => $q->where('department_id', $this->selectedDepartmentId))
            ->orderBy('name')
            ->paginate(10);
    }

    #[Computed]
    public function rootRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::query()
            ->with(['department', 'users', 'children.department', 'children.users', 'children.children'])
            ->when($this->selectedDepartmentId, function ($query) {
                $query->where('department_id', $this->selectedDepartmentId)
                    ->where(function ($q) {
                        $q->whereNull('parent_role_id')
                            ->orWhereDoesntHave('parent', function ($pq) {
                                $pq->where('department_id', $this->selectedDepartmentId);
                            });
                    });
            }, function ($query) {
                $query->whereNull('parent_role_id');
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function parentRoleOptions(): array
    {
        return Role::query()
            ->with(['department'])
            ->when($this->editingRoleId, fn ($q) => $q->where('id', '!=', $this->editingRoleId))
            ->orderBy('name')
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->name.' (Department: '.($r->department?->name ?? 'Global').')',
            ])
            ->toArray();
    }

    #[Computed]
    public function users(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Human Resource Roles & Hierarchy" subtitle="Manage Human Resource roles belonging to departments with parent-child reporting tree hierarchy." separator>
        <x-slot:actions>
            <x-button label="New Role" icon="o-plus" class="btn-primary" wire:click="openCreateRoleModal" />
        </x-slot:actions>
    </x-header>

    <!-- Department Scope Filter -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold">Filter Department</h3>
                <p class="text-sm text-gray-500">Filter roles by Human Resource Department scope.</p>
            </div>
            <div class="w-full md:w-72">
                <select wire:model.live="selectedDepartmentId" class="select select-bordered w-full">
                    <option value="">🌐 All Departments (Global)</option>
                    @foreach($this->departments as $dept)
                        <option value="{{ $dept->id }}">🏢 Department: {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-card>

    <!-- Roles Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Role Name</th>
                        <th>Department</th>
                        <th>Reports To (Parent Role)</th>
                        <th>Assigned Users</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->roles as $role)
                        <tr onclick="Livewire.navigate('{{ route('roles.show', $role->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td>
                                <div>
                                    <a href="{{ route('roles.show', $role->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                        {{ $role->name }}
                                    </a>
                                    @if($role->slug === 'super-admin')
                                        <span class="badge badge-warning badge-xs font-semibold mt-0.5">System Protected</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                    {{ $role->department?->name ?? 'Global / Company-Wide' }}
                                </span>
                            </td>
                            <td>
                                <span class="font-medium text-primary">
                                    {{ $role->parentRole?->name ?? 'Top Level' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $role->users->count() }} Staff Members</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-gray-500">
                                <x-icon name="o-user-group" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No Human Resource roles found</p>
                                <p class="text-xs text-gray-400 mt-1">Get started by creating a new Human Resource role definition.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->roles->links() }}
    </div>

    <!-- Role Create/Edit Modal -->
    <x-modal wire:model="roleModal" title="{{ $editingRoleId ? 'Edit Role' : 'Create Human Resource Role' }}">
        <div class="space-y-4">
            <x-input label="Role Name" wire:model="roleName" placeholder="e.g. Lead Electrical Engineer" required />
            <x-textarea label="Description" wire:model="roleDescription" placeholder="Brief summary of permissions/responsibilities..." rows="3" />

            <div>
                <label class="block text-sm font-medium mb-1">Human Resource Department</label>
                <select wire:model="roleDepartmentId" class="select select-bordered w-full">
                    <option value="">-- None (Global) --</option>
                    @foreach($this->departments as $dept)
                        <option value="{{ $dept->id }}">🏢 {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Parent Role (Hierarchy Tree)</label>
                <select wire:model="parentRoleId" class="select select-bordered w-full">
                    <option value="">-- None (Root Role) --</option>
                    @foreach($this->parentRoleOptions as $option)
                        <option value="{{ $option['id'] }}">{{ $option['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('roleModal', false)" />
            <x-button label="Save Role" class="btn-primary" wire:click="saveRole" />
        </x-slot:actions>
    </x-modal>

    <!-- Assign User to Role Modal -->
    <x-modal wire:model="assignUserModal" title="Assign User to Role">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select User</label>
                <select wire:model="assignUserId" class="select select-bordered w-full">
                    <option value="">-- Select User --</option>
                    @foreach($this->users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('assignUserModal', false)" />
            <x-button label="Assign User" class="btn-primary" wire:click="assignUserToRole" />
        </x-slot:actions>
    </x-modal>
</div>
