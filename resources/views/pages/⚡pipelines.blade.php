<?php

use App\Models\Department;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Project;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Pipelines Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public string $departmentFilter = '';
    public string $typeFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDepartmentFilter(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    // Stage Manager Modal State
    public bool $stageModal = false;
    public ?Pipeline $activePipeline = null;
    public ?int $editingStageId = null;
    public string $stage_name = '';
    public string $stage_color = '#3b82f6';
    public int $stage_probability = 50;
    public int $stage_sort_order = 1;
    public bool $stage_is_won = false;
    public bool $stage_is_lost = false;

    public const TYPES = [
        'sales' => 'Sales & Business Development',
        'procurement' => 'Procurement & Supply Chain',
        'operations' => 'Operations & Maintenance (O&M)',
        'engineering' => 'Engineering & Design Feasibility',
        'custom' => 'Custom Workflow',
    ];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage pipelines.');
    }

    public function deletePipeline(int $id): void
    {
        $p = Pipeline::withCount('leads')->findOrFail($id);

        if ($p->leads_count > 0) {
            $this->error("Cannot delete pipeline '{$p->name}' because it contains {$p->leads_count} active lead(s).");
            return;
        }

        $pName = $p->name;
        $p->delete();
        $this->success("Pipeline '{$pName}' deleted successfully.");
    }

    // Stage Management Methods
    public function openStageModal(int $pipelineId): void
    {
        $this->resetStageForm();
        $this->activePipeline = Pipeline::with('stages')->findOrFail($pipelineId);
        $this->stageModal = true;
    }

    public function editStage(int $stageId): void
    {
        $stage = PipelineStage::findOrFail($stageId);
        $this->editingStageId = $stage->id;
        $this->stage_name = $stage->name;
        $this->stage_color = $stage->color ?? '#3b82f6';
        $this->stage_probability = $stage->probability;
        $this->stage_sort_order = $stage->sort_order;
        $this->stage_is_won = $stage->is_won;
        $this->stage_is_lost = $stage->is_lost;
    }

    public function saveStage(): void
    {
        $this->validate([
            'stage_name' => 'required|string|max:255',
            'stage_color' => 'required|string|max:20',
            'stage_probability' => 'required|integer|min:0|max:100',
            'stage_sort_order' => 'required|integer|min:1',
            'stage_is_won' => 'boolean',
            'stage_is_lost' => 'boolean',
        ]);

        if (! $this->activePipeline) {
            return;
        }

        PipelineStage::updateOrCreate(
            ['id' => $this->editingStageId],
            [
                'pipeline_id' => $this->activePipeline->id,
                'name' => $this->stage_name,
                'slug' => Str::slug($this->stage_name),
                'color' => $this->stage_color,
                'probability' => $this->stage_probability,
                'sort_order' => $this->stage_sort_order,
                'is_won' => $this->stage_is_won,
                'is_lost' => $this->stage_is_lost,
                'updated_by' => auth()->id(),
            ]
        );

        $isEdit = (bool) $this->editingStageId;
        $this->resetStageForm();
        $this->activePipeline->load('stages');
        $this->success($isEdit ? 'Stage updated successfully.' : 'Stage created successfully.');
    }

    public function deleteStage(int $stageId): void
    {
        $stage = PipelineStage::withCount('leads')->findOrFail($stageId);

        if ($stage->leads_count > 0) {
            $this->error("Cannot delete stage '{$stage->name}' because it contains {$stage->leads_count} lead(s). Move them first.");
            return;
        }

        $stgName = $stage->name;
        $stage->delete();
        if ($this->activePipeline) {
            $this->activePipeline->load('stages');
        }
        $this->success("Stage '{$stgName}' deleted successfully.");
    }

    public function swapStageOrder(int $draggedStageId, int $targetStageId): void
    {
        $dragged = PipelineStage::find($draggedStageId);
        $target = PipelineStage::find($targetStageId);

        if (! $dragged || ! $target || $dragged->pipeline_id !== $target->pipeline_id) {
            return;
        }

        $draggedOrder = $dragged->sort_order;
        $targetOrder = $target->sort_order;

        $dragged->update(['sort_order' => $targetOrder]);
        $target->update(['sort_order' => $draggedOrder]);

        if ($this->activePipeline) {
            $this->activePipeline->load('stages');
        }
        $this->success('Stage reordered successfully.');
    }

    public function moveStageUp(int $stageId): void
    {
        $stage = PipelineStage::findOrFail($stageId);
        $previous = PipelineStage::where('pipeline_id', $stage->pipeline_id)
            ->where('sort_order', '<', $stage->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            $this->swapStageOrder($stage->id, $previous->id);
        }
    }

    public function moveStageDown(int $stageId): void
    {
        $stage = PipelineStage::findOrFail($stageId);
        $next = PipelineStage::where('pipeline_id', $stage->pipeline_id)
            ->where('sort_order', '>', $stage->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            $this->swapStageOrder($stage->id, $next->id);
        }
    }

    private function resetStageForm(): void
    {
        $this->editingStageId = null;
        $this->stage_name = '';
        $this->stage_color = '#3b82f6';
        $this->stage_probability = 50;
        $this->stage_sort_order = ($this->activePipeline?->stages->max('sort_order') ?? 0) + 1;
        $this->stage_is_won = false;
        $this->stage_is_lost = false;
        $this->resetValidation();
    }

    #[Computed]
    public function pipelines()
    {
        return Pipeline::query()
            ->with(['department', 'stages', 'projects'])
            ->withCount(['leads'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->when($this->departmentFilter, fn ($query) => $query->where('department_id', $this->departmentFilter))
            ->when($this->typeFilter, fn ($query) => $query->where('type', $this->typeFilter))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function projectsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Project::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Pipelines Management" subtitle="Configure workflow pipelines, link to departments & projects, and define stage probability milestones." separator>
        <x-slot:actions>
            <x-button label="New Pipeline" icon="o-plus" class="btn-primary" :link="route('pipelines.create')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <!-- Search & Filter Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <x-input icon="o-magnifying-glass" placeholder="Search pipelines..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>

            <div>
                <select wire:model.live="departmentFilter" class="select select-bordered w-full text-sm">
                    <option value="">All Departments</option>
                    @foreach($this->departmentsList as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="typeFilter" class="select select-bordered w-full text-sm">
                    <option value="">All Pipeline Types</option>
                    @foreach(App\Models\Pipeline::TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-card>

    <!-- Pipelines Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Pipeline Name</th>
                        <th>Type</th>
                        <th>Department</th>
                        <th>Status Badges</th>
                        <th>Stages</th>
                        <th>Leads Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->pipelines as $pipeline)
                        <tr onclick="Livewire.navigate('{{ route('pipelines.show', $pipeline->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td>
                                <div>
                                    <a href="{{ route('pipelines.show', $pipeline->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                        {{ $pipeline->name }}
                                    </a>
                                    @if($pipeline->description)
                                        <span class="text-[11px] text-gray-400 block truncate max-w-xs">{{ $pipeline->description }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300 capitalize">
                                    {{ App\Models\Pipeline::TYPES[$pipeline->type] ?? ucfirst($pipeline->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                    {{ $pipeline->department?->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    @if($pipeline->is_default)
                                        <span class="badge badge-warning badge-sm font-semibold">Default</span>
                                    @endif
                                    @if($pipeline->is_active)
                                        <span class="badge badge-success badge-sm">Active</span>
                                    @else
                                        <span class="badge badge-ghost badge-sm">Inactive</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $pipeline->stages->count() }} Stages</span>
                            </td>
                            <td>
                                <span class="badge badge-primary badge-sm font-semibold">{{ $pipeline->leads_count }} Leads</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
                                <x-icon name="o-funnel" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No pipelines configured</p>
                                <p class="text-xs text-gray-400 mt-1">Get started by creating a new workflow pipeline for sales, procurement, or maintenance.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->pipelines->links() }}
    </div>

    <!-- Stage Manager Modal -->
    <x-modal wire:model="stageModal" title="Manage Stages for: {{ $activePipeline?->name }}" class="max-w-4xl">
        <div class="space-y-6">
            <!-- Stage Form -->
            <div class="p-4 bg-neutral-50 dark:bg-neutral-800/60 rounded-xl space-y-3 border border-neutral-200 dark:border-neutral-700">
                <h4 class="font-bold text-sm text-base-content">{{ $editingStageId ? 'Edit Stage' : 'Add New Stage' }}</h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="Stage Name" wire:model="stage_name" placeholder="e.g. Feasibility Study" required />
                    
                    <div>
                        <label class="block text-xs font-medium mb-1">Color Code</label>
                        <div class="flex items-center gap-2">
                            <input type="color" wire:model="stage_color" class="w-10 h-10 rounded border cursor-pointer" />
                            <x-input wire:model="stage_color" placeholder="#3b82f6" class="w-full" />
                        </div>
                    </div>

                    <x-input label="Win Probability (%)" type="number" min="0" max="100" wire:model="stage_probability" placeholder="50" required />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                    <x-input label="Sort Order" type="number" min="1" wire:model="stage_sort_order" required />
                    
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium mt-4">
                        <input type="checkbox" wire:model="stage_is_won" class="checkbox checkbox-sm checkbox-success" />
                        <span>Won Stage (100% Win)</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium mt-4">
                        <input type="checkbox" wire:model="stage_is_lost" class="checkbox checkbox-sm checkbox-error" />
                        <span>Lost Stage (0% Win)</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    @if($editingStageId)
                        <x-button label="Cancel Edit" class="btn-xs" wire:click="resetStageForm" />
                    @endif
                    <x-button label="{{ $editingStageId ? 'Update Stage' : 'Add Stage' }}" class="btn-xs btn-primary" wire:click="saveStage" />
                </div>
            </div>

            <!-- Existing Stages Table -->
            <div class="space-y-2">
                <h4 class="font-bold text-sm">Existing Stages</h4>
                <div class="space-y-2" x-data="{ draggedId: null, dropTargetId: null }">
                    @forelse($activePipeline?->stages ?? [] as $stg)
                        <div class="transition-all duration-200"
                             x-on:dragstart="
                                event.dataTransfer.effectAllowed = 'move';
                                event.dataTransfer.setData('text/plain', '{{ $stg->id }}');
                                setTimeout(() => { draggedId = {{ $stg->id }}; }, 0);
                             "
                             x-on:dragend="draggedId = null; dropTargetId = null"
                             x-on:dragover.prevent="if (draggedId && draggedId != {{ $stg->id }}) { dropTargetId = {{ $stg->id }}; }"
                             x-on:dragleave.self="if (dropTargetId == {{ $stg->id }}) { dropTargetId = null; }"
                             x-on:drop.prevent="
                                let source = draggedId;
                                let target = {{ $stg->id }};
                                draggedId = null;
                                dropTargetId = null;
                                if (source && source != target) {
                                    $wire.swapStageOrder(source, target);
                                }
                             ">
                            <!-- Drop indicator gap that shifts other items -->
                            <div x-show="dropTargetId == {{ $stg->id }} && draggedId != {{ $stg->id }}"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 max-h-0"
                                 x-transition:enter-end="opacity-100 max-h-14"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 max-h-14"
                                 x-transition:leave-end="opacity-0 max-h-0"
                                 class="h-14 border-2 border-dashed border-primary/60 bg-primary/5 rounded-lg flex items-center justify-center text-xs font-semibold text-primary/80 mb-2 overflow-hidden">
                                ↕ Drop here
                            </div>

                            <!-- Stage Card - collapses when being dragged -->
                            <div class="p-3 border border-neutral-200 dark:border-neutral-700 rounded-lg flex items-center justify-between gap-3 bg-base-100 cursor-grab active:cursor-grabbing transition-all duration-200 overflow-hidden hover:border-primary/50"
                                 :style="draggedId == {{ $stg->id }} ? 'opacity:0; max-height:0; padding:0; margin:0; border-width:0;' : ''"
                                 draggable="true">
                                <div class="flex items-center gap-3 pointer-events-none select-none">
                                    <span class="text-gray-400 font-extrabold text-base" title="Drag to reorder stage">⋮⋮</span>
                                    <div class="w-4 h-4 rounded-full shrink-0" style="background-color: {{ $stg->color }};"></div>
                                    <div>
                                        <h5 class="font-bold text-sm text-base-content">{{ $stg->name }}</h5>
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <span>Sort: {{ $stg->sort_order }}</span>
                                            <span>•</span>
                                            <span>Probability: {{ $stg->probability }}%</span>
                                            @if($stg->is_won)
                                                <span class="badge badge-success badge-xs">WON</span>
                                            @endif
                                            @if($stg->is_lost)
                                                <span class="badge badge-error badge-xs">LOST</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1">
                                    <x-button icon="o-chevron-up" class="btn-xs btn-ghost text-gray-500 hover:text-primary" wire:click="moveStageUp({{ $stg->id }})" title="Move stage up" />
                                    <x-button icon="o-chevron-down" class="btn-xs btn-ghost text-gray-500 hover:text-primary" wire:click="moveStageDown({{ $stg->id }})" title="Move stage down" />
                                    <x-button icon="o-pencil" class="btn-xs btn-ghost text-primary" wire:click="editStage({{ $stg->id }})" />
                                    <x-button icon="o-trash" class="btn-xs btn-ghost text-error" wire:click="deleteStage({{ $stg->id }})" wire:confirm="Delete stage '{{ $stg->name }}'?" />
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-gray-400 italic">No stages configured yet. Use the form above to add the first stage.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Close" wire:click="$set('stageModal', false)" />
        </x-slot:actions>
    </x-modal>
</div>
