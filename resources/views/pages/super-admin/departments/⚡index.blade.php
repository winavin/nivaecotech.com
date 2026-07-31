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

    public function updatedSearch(): void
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

    public function openCreateModal(): void
    {
        $this->resetForm();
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
        return Department::query()
            ->when($this->editingDepartmentId, function ($query) {
                $query->where('id', '!=', $this->editingDepartmentId);
            })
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
                    if ($value && $this->editingDepartmentId && (int) $value === (int) $this->editingDepartmentId) {
                        $fail('A department cannot be its own parent.');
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
            ->latest()
            ->paginate(10);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Departments Management" subtitle="Manage organization departments, parent-child department trees, and HR role scopes." separator>
        <x-slot:actions>
            <x-button label="New Department" icon="o-plus" class="btn-primary" wire:click="openCreateModal" />
        </x-slot:actions>
    </x-header>

    <!-- Search & Filter Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-96">
                <x-input icon="o-magnifying-glass" placeholder="Search departments..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
            <div class="text-xs text-gray-500">
                Total Departments: <strong class="text-primary">{{ $this->departments->total() }}</strong>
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
                        <th>Parent Department</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Sub-Departments</th>
                        <th>Roles Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->departments as $dept)
                        <tr onclick="Livewire.navigate('{{ route('departments.show', $dept->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td>
                                <a href="{{ route('departments.show', $dept->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                    {{ $dept->name }}
                                </a>
                            </td>
                            <td>
                                @if($dept->parent)
                                    <span class="badge badge-outline badge-primary badge-sm font-semibold">
                                        🏢 {{ $dept->parent->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Root Department</span>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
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
        <div class="space-y-4">
            <x-input label="Department Name" wire:model="name" placeholder="e.g. Engineering or Bookkeeping" required />
            
            <div class="form-control w-full">
                <label class="label">
                    <span class="label-text font-semibold text-xs">Parent Department (Optional)</span>
                </label>
                <select wire:model="parent_department_id" class="select select-bordered w-full text-xs">
                    <option value="">None (Root Department)</option>
                    @foreach($this->availableParents as $parentOption)
                        <option value="{{ $parentOption->id }}">🏢 {{ $parentOption->name }}</option>
                    @endforeach
                </select>
            </div>

            <x-textarea label="Description" wire:model="description" placeholder="Brief description of the department's responsibilities..." rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('departmentModal', false)" />
            <x-button label="{{ $editingDepartmentId ? 'Update Department' : 'Create Department' }}" class="btn-primary" wire:click="saveDepartment" />
        </x-slot:actions>
    </x-modal>
</div>


