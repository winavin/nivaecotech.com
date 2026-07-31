<?php

use App\Models\Department;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Department Details')] class extends Component {
    use Toast;

    public Department $department;

    // Edit Modal
    public bool $editModal = false;
    public ?int $parent_department_id = null;
    public string $name = '';
    public string $description = '';

    public function mount(Department $department): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');
        $this->department = $department->load(['parent', 'children', 'roles', 'projects']);
    }

    public function openEditModal(): void
    {
        $this->name = $this->department->name;
        $this->parent_department_id = $this->department->parent_department_id;
        $this->description = $this->department->description ?? '';
        $this->editModal = true;
    }

    #[Computed]
    public function availableParents()
    {
        return Department::query()
            ->where('id', '!=', $this->department->id)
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
                    if ($value && (int) $value === (int) $this->department->id) {
                        $fail('A department cannot be its own parent.');
                    }
                },
            ],
            'description' => 'nullable|string',
        ]);

        $this->department->update([
            'name' => $this->name,
            'parent_department_id' => $this->parent_department_id ?: null,
            'slug' => Str::slug($this->name),
            'description' => $this->description ?: null,
        ]);

        $this->department->refresh()->load(['parent', 'children', 'roles', 'projects']);
        $this->editModal = false;
        $this->success('Department updated successfully.');
    }

    public function deleteDepartment(): void
    {
        if ($this->department->children()->count() > 0) {
            $this->error("Cannot delete department '{$this->department->name}' because it has sub-department(s).");
            return;
        }

        if ($this->department->roles()->count() > 0) {
            $this->error("Cannot delete department '{$this->department->name}' because it has assigned role(s).");
            return;
        }

        $name = $this->department->name;
        $this->department->delete();
        $this->success("Department '{$name}' deleted successfully.");
        $this->redirect(route('departments.index'), navigate: true);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->department->name }}" subtitle="Corporate Department & Organizational Scope" separator>
        <x-slot:actions>
            <x-button label="Back to Departments" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('departments.index')" wire:navigate />
            <x-button label="Edit Department" icon="o-pencil" class="btn-outline btn-primary btn-sm" wire:click="openEditModal" />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteDepartment" wire:confirm="Are you sure you want to delete department '{{ $this->department->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    @if($this->department->parent)
        <div class="flex items-center gap-2 text-xs bg-primary/10 text-primary px-4 py-2.5 rounded-xl border border-primary/20">
            <span>Parent Department:</span>
            <a href="{{ route('departments.show', $this->department->parent->id) }}" wire:navigate class="font-bold underline hover:text-primary-focus">
                🏢 {{ $this->department->parent->name }}
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Assigned Roles</h3>

            <div class="space-y-2">
                @forelse($this->department->roles as $role)
                    <a href="{{ route('roles.show', $role->id) }}" wire:navigate class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl hover:bg-base-200 transition">
                        <div>
                            <span class="font-bold text-sm text-base-content">{{ $role->name }}</span>
                            <span class="text-xs text-gray-400 block">{{ $role->slug }}</span>
                        </div>
                        <span class="text-xs text-primary font-semibold">View Role &rarr;</span>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 italic">No roles associated with this department yet.</p>
                @endforelse
            </div>

            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2 pt-4">Sub-Departments</h3>
            <div class="space-y-2">
                @forelse($this->department->children as $child)
                    <a href="{{ route('departments.show', $child->id) }}" wire:navigate class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl hover:bg-base-200 transition">
                        <div>
                            <span class="font-bold text-sm text-base-content">🏢 {{ $child->name }}</span>
                            <span class="text-xs text-gray-400 block">{{ $child->description ?? 'No description' }}</span>
                        </div>
                        <span class="text-xs text-primary font-semibold">View Sub-Department &rarr;</span>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 italic">No sub-departments created under {{ $this->department->name }}.</p>
                @endforelse
            </div>

            @if($this->department->description)
                <div class="pt-4 border-t border-neutral-200 dark:border-neutral-700">
                    <h4 class="text-sm font-bold mb-2">Description</h4>
                    <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">{{ $this->department->description }}</p>
                </div>
            @endif
        </x-card>

        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Department Projects</h3>

            <div class="space-y-2 text-xs">
                @forelse($this->department->projects as $project)
                    <a href="{{ route('projects.show', $project->id) }}" wire:navigate class="block p-2.5 bg-base-200/50 rounded-lg hover:bg-base-200 transition">
                        <span class="font-bold text-info block">{{ $project->code }} - {{ $project->name }}</span>
                        <span class="text-[11px] text-gray-400 capitalize">{{ $project->status_label }}</span>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 italic">No projects assigned to this department.</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Edit Modal -->
    <x-modal wire:model="editModal" title="Edit Department" class="max-w-md">
        <div class="space-y-4">
            <x-input label="Department Name" wire:model="name" required />
            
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

            <x-textarea label="Description" wire:model="description" rows="3" />
        </div>
        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('editModal', false)" />
            <x-button label="Save Changes" class="btn-primary" wire:click="saveDepartment" />
        </x-slot:actions>
    </x-modal>
</div>

