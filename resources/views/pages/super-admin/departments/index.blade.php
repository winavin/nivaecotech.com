<?php

use App\Models\Department;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Departments Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public string $filterType = ''; // '', 'root', 'children'

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterType(): void
    {
        $this->resetPage();
    }

    // Department Form State
    public bool $departmentModal = false;
    public ?int $editingDepartmentId = null;
    public ?int $parent_department_id = null;
    public string $name = '';
    public string $description = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage departments.');
    }

    public function openCreateModal(?int $parentId = null): void
    {
        $this->resetForm();
        if ($parentId) {
            $this->parent_department_id = $parentId;
        }
        $this->departmentModal = true;
    }

    public function openEditModal(int $departmentId): void
    {
        $this->resetForm();
        $department = Department::findOrFail($departmentId);

        $this->editingDepartmentId = $department->id;
        $this->parent_department_id = $department->parent_department_id;
        $this->name = $department->name;
        $this->description = $department->description ?? '';
        $this->departmentModal = true;
    }

    #[Computed]
    public function availableParents()
    {
        if (! $this->editingDepartmentId) {
            return Department::orderBy('name')->get();
        }

        $editingDept = Department::with('children.children')->find($this->editingDepartmentId);
        $excludeIds = array_merge([$this->editingDepartmentId], $editingDept ? $editingDept->getDescendantIds() : []);

        return Department::query()
            ->whereNotIn('id', $excludeIds)
            ->orderBy('name')
            ->get();
    }

    public function saveDepartment(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'parent_department_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
                function ($attribute, $value, $fail) {
                    if ($value && $this->editingDepartmentId) {
                        if ((int) $value === (int) $this->editingDepartmentId) {
                            $fail('A department cannot be its own parent.');
                        }
                        $editingDept = Department::with('children.children')->find($this->editingDepartmentId);
                        if ($editingDept && in_array((int) $value, $editingDept->getDescendantIds())) {
                            $fail('Cannot assign a sub-department as parent department (circular dependency).');
                        }
                    }
                },
            ],
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($this->name);

        Department::updateOrCreate(
            ['id' => $this->editingDepartmentId],
            [
                'name' => $this->name,
                'parent_department_id' => $this->parent_department_id ?: null,
                'slug' => $slug,
                'description' => $this->description ?: null,
            ]
        );

        $isEdit = (bool) $this->editingDepartmentId;
        $this->departmentModal = false;
        $this->resetForm();
        $this->success($isEdit ? 'Department updated successfully.' : 'Department created successfully.');
    }

    public function deleteDepartment(int $departmentId): void
    {
        $department = Department::withCount(['roles', 'children'])->findOrFail($departmentId);

        if ($department->children_count > 0) {
            $this->error("Cannot delete department '{$department->name}' because it has {$department->children_count} sub-department(s).");

            return;
        }

        if ($department->roles_count > 0) {
            $this->error("Cannot delete department '{$department->name}' because it has {$department->roles_count} role(s) assigned.");

            return;
        }

        $departmentName = $department->name;
        $department->delete();

        $this->success("Department '{$departmentName}' deleted successfully.");
    }

    private function resetForm(): void
    {
        $this->editingDepartmentId = null;
        $this->parent_department_id = null;
        $this->name = '';
        $this->description = '';
        $this->resetValidation();
    }

    #[Computed]
    public function departments()
    {
        return Department::query()
            ->with(['parent'])
            ->withCount(['roles', 'children'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterType === 'root', function ($query) {
                $query->whereNull('parent_department_id');
            })
            ->when($this->filterType === 'children', function ($query) {
                $query->whereNotNull('parent_department_id');
            })
            ->latest()
            ->paginate(12);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Departments Management" subtitle="Manage organization departments, parent-child department trees, and HR role scopes." separator>
        <x-slot:actions>
            <x-button label="New Department" icon="o-plus" class="btn-primary" wire:click="openCreateModal(null)" />
        </x-slot:actions>
    </x-header>

    <!-- Search & Filter Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <div class="w-full sm:w-80">
                    <x-input icon="o-magnifying-glass" placeholder="Search departments..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
                </div>
                <select wire:model.live="filterType" class="select select-bordered select-sm w-full sm:w-48 text-xs">
                    <option value="">🌐 All Departments</option>
                    <option value="root">🏢 Root Departments Only</option>
                    <option value="children">↳ Sub-Departments Only</option>
                </select>
            </div>
            <div class="text-xs text-gray-500">
                Showing <strong class="text-primary">{{ $this->departments->count() }}</strong> of <strong class="text-primary">{{ $this->departments->total() }}</strong> departments
            </div>
        </div>
    </x-card>

    <!-- Departments Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Department Name</th>
                        <th>Hierarchy / Parent</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Sub-Depts</th>
                        <th>Roles</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->departments as $dept)
                        <tr class="hover:bg-base-200/50 transition">
                            <td>
                                <div class="flex items-center gap-2">
                                    @if($dept->parent)
                                        <span class="text-gray-400 font-mono">↳</span>
                                    @endif
                                    <a href="{{ route('departments.show', $dept->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                        {{ $dept->name }}
                                    </a>
                                </div>
                            </td>
                            <td>
                                @if($dept->parent)
                                    <a href="{{ route('departments.show', $dept->parent->id) }}" wire:navigate class="badge badge-outline badge-primary badge-sm font-semibold hover:bg-primary hover:text-white transition">
                                        🏢 {{ $dept->parent->name }}
                                    </a>
                                @else
                                    <span class="badge badge-soft badge-accent badge-sm font-medium">Root Department</span>
                                @endif
                            </td>
                            <td>
                                <span class="font-mono text-gray-400">{{ $dept->slug }}</span>
                            </td>
                            <td class="truncate max-w-xs text-gray-500">
                                {{ $dept->description ?? 'No description' }}
                            </td>
                            <td>
                                <span class="badge badge-ghost badge-sm font-medium">{{ $dept->children_count }} Sub-depts</span>
                            </td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $dept->roles_count }} Roles</span>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <x-button icon="o-plus-circle" wire:click="openCreateModal({{ $dept->id }})" tooltip="Add Sub-Department" class="btn-ghost btn-xs text-success" />
                                    <x-button icon="o-eye" :link="route('departments.show', $dept->id)" wire:navigate tooltip="View Details" class="btn-ghost btn-xs text-info" />
                                    <x-button icon="o-pencil" wire:click="openEditModal({{ $dept->id }})" tooltip="Edit Department" class="btn-ghost btn-xs text-primary" />
                                    <x-button icon="o-trash" wire:click="deleteDepartment({{ $dept->id }})" wire:confirm="Are you sure you want to delete department '{{ $dept->name }}'?" tooltip="Delete Department" class="btn-ghost btn-xs text-error" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-500">
                                <x-icon name="o-user-group" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No departments found</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($search)
                                        No departments match your search criteria "{{ $search }}".
                                    @else
                                        Get started by creating your first department.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->departments->links() }}
    </div>

    <!-- Create / Edit Department Modal -->
    <x-modal wire:model="departmentModal" title="{{ $editingDepartmentId ? 'Edit Department' : 'Create New Department' }}">
        <x-form wire:submit="saveDepartment">
            <x-input label="Department Name" wire:model="name" placeholder="e.g. Engineering or Bookkeeping" />
            <x-select label="Parent Department (Optional)" wire:model="parent_department_id" :options="$this->availableParents" placeholder="None (Root Department)" />
            <x-textarea label="Description" wire:model="description" placeholder="Brief description of the department's responsibilities..." rows="3" />

            <x-slot:actions>
                <x-button label="Cancel" wire:click="$set('departmentModal', false)" />
                <x-button label="{{ $editingDepartmentId ? 'Update Department' : 'Create Department' }}" class="btn-primary" type="submit" spinner="saveDepartment" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>



