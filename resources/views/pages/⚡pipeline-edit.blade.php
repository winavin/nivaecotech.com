<?php

use App\Models\Department;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Project;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Edit Pipeline')] class extends Component {
    use Toast;

    public Pipeline $pipeline;

    public string $name = '';
    public string $type = 'sales';
    public ?int $department_id = null;
    public string $description = '';
    public bool $is_default = false;
    public bool $is_active = true;
    public bool $hasProjects = false;
    public array $selectedProjectIds = [];

    // Stage Form State
    public ?int $editingStageId = null;
    public string $stage_name = '';
    public string $stage_color = '#3b82f6';
    public int $stage_probability = 50;
    public int $stage_sort_order = 1;
    public bool $stage_is_won = false;
    public bool $stage_is_lost = false;

    public function mount(Pipeline $pipeline): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can edit pipelines.');

        $this->pipeline = $pipeline->load(['department', 'stages', 'projects']);

        $this->name = $pipeline->name;
        $this->type = $pipeline->type ?? 'sales';
        $this->department_id = $pipeline->department_id;
        $this->description = $pipeline->description ?? '';
        $this->is_default = (bool) ($pipeline->is_default ?? false);
        $this->is_active = (bool) ($pipeline->is_active ?? true);
        $this->selectedProjectIds = $pipeline->projects->pluck('id')->toArray();
        $this->hasProjects = ! empty($this->selectedProjectIds);

        $this->resetStageForm();
    }

    public function savePipeline(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'selectedProjectIds' => 'nullable|array',
            'selectedProjectIds.*' => 'exists:projects,id',
        ]);

        if ($this->is_default) {
            Pipeline::where('id', '!=', $this->pipeline->id)->update(['is_default' => false]);
        }

        $this->pipeline->update([
            'name' => $this->name,
            'type' => $this->type,
            'department_id' => $this->department_id,
            'description' => $this->description ?: null,
            'is_default' => $this->is_default,
            'is_active' => $this->is_active,
            'updated_by' => auth()->id(),
        ]);

        if ($this->hasProjects) {
            $this->pipeline->projects()->sync($this->selectedProjectIds);
        } else {
            $this->pipeline->projects()->sync([]);
        }
        $this->pipeline->refresh();

        $this->success('Pipeline updated successfully.');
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

        PipelineStage::updateOrCreate(
            ['id' => $this->editingStageId],
            [
                'pipeline_id' => $this->pipeline->id,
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
        $this->pipeline->load('stages');
        $this->success($isEdit ? 'Stage updated successfully.' : 'Stage created successfully.');
    }

    public function deleteStage(int $stageId): void
    {
        $stage = PipelineStage::withCount('leads')->findOrFail($stageId);

        if ($stage->leads_count > 0) {
            $this->error("Cannot delete stage '{$stage->name}' because it contains {$stage->leads_count} lead(s).");
            return;
        }

        $stgName = $stage->name;
        $stage->delete();
        $this->pipeline->load('stages');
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

        $this->pipeline->load('stages');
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

    public function resetStageForm(): void
    {
        $this->editingStageId = null;
        $this->stage_name = '';
        $this->stage_color = '#3b82f6';
        $this->stage_probability = 50;
        $this->stage_sort_order = ($this->pipeline->stages->max('sort_order') ?? 0) + 1;
        $this->stage_is_won = false;
        $this->stage_is_lost = false;
        $this->resetValidation();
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
    <x-header title="Edit Pipeline — {{ $this->pipeline->name }}" subtitle="Modify pipeline parameters, assigned department, connected projects, and stages." separator>
        <x-slot:actions>
            <x-button label="Back to Pipelines" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('pipelines.index')" wire:navigate />
            <x-button label="Save Changes" icon="o-check" class="btn-primary btn-sm" wire:click="savePipeline" />
        </x-slot:actions>
    </x-header>

    <!-- Pipeline Overview Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Card -->
        <x-card title="Pipeline Configuration" subtitle="General details and project connections" class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700">
            <div class="space-y-4">
                <x-input label="Pipeline Name" wire:model="name" placeholder="e.g. Solar Park EPC Pipeline" required />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Associated Department <span class="text-error">*</span></label>
                        <select wire:model="department_id" class="select select-bordered w-full" required>
                            <option value="">-- Select Department --</option>
                            @foreach($this->departmentsList as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Pipeline Type <span class="text-error">*</span></label>
                        <select wire:model="type" class="select select-bordered w-full" required>
                            @foreach(App\Models\Pipeline::TYPES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="flex items-center gap-2 cursor-pointer text-sm font-medium">
                        <input type="checkbox" wire:model.live="hasProjects" class="checkbox checkbox-sm checkbox-primary" />
                        <span>Connect to Projects</span>
                    </label>

                    @if($hasProjects)
                        <div class="grid grid-cols-1 gap-2 max-h-48 overflow-y-auto p-2 border border-neutral-200 dark:border-neutral-700 rounded-lg">
                            @forelse($this->projectsList as $prj)
                                <label class="flex items-center gap-2 text-xs p-1 hover:bg-neutral-100 dark:hover:bg-neutral-800 rounded cursor-pointer">
                                    <input type="checkbox" value="{{ $prj->id }}" wire:model="selectedProjectIds" class="checkbox checkbox-xs checkbox-primary" />
                                    <span class="truncate">{{ $prj->name }}</span>
                                </label>
                            @empty
                                <p class="text-xs text-gray-400 p-2 italic">No projects available for binding.</p>
                            @endforelse
                        </div>
                    @endif
                </div>

                <x-textarea label="Pipeline Description" wire:model="description" placeholder="Description of the pipeline process..." rows="3" />

                <div class="flex items-center gap-6 pt-2 border-t border-neutral-200 dark:border-neutral-700">
                    <label class="flex items-center gap-2 cursor-pointer text-sm">
                        <input type="checkbox" wire:model="is_default" class="toggle toggle-primary" />
                        <span>System Default Pipeline</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-sm">
                        <input type="checkbox" wire:model="is_active" class="toggle toggle-success" />
                        <span>Pipeline Active</span>
                    </label>
                </div>
            </div>

            <x-slot:actions>
                <x-button label="Save Pipeline Details" class="btn-primary" wire:click="savePipeline" icon="o-check" />
            </x-slot:actions>
        </x-card>

        <!-- Pipeline Stats & Summary Card -->
        <x-card title="Summary & Info" class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 font-semibold uppercase block">Pipeline Name</span>
                    <span class="font-bold text-sm text-base-content">{{ $this->pipeline->name }}</span>
                </div>

                <div>
                    <span class="text-gray-400 font-semibold uppercase block">Department</span>
                    <span class="font-semibold text-primary">{{ $this->pipeline->department?->name ?? 'Unassigned' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 font-semibold uppercase block">Total Stages</span>
                    <span class="font-bold text-base-content">{{ $this->pipeline->stages->count() }} stages</span>
                </div>

                <div>
                    <span class="text-gray-400 font-semibold uppercase block">Connected Projects</span>
                    <span class="font-bold text-base-content">{{ count($this->selectedProjectIds) }} projects</span>
                </div>

                <div>
                    <span class="text-gray-400 font-semibold uppercase block">Total Leads</span>
                    <span class="font-bold text-emerald-600">{{ $this->pipeline->leads()->count() }} leads</span>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Stage Management Section -->
    <x-card title="Pipeline Stages Management" subtitle="Define stage order, colors, and win probability percentages." class="border border-neutral-200 dark:border-neutral-700">
        <div class="space-y-6">
            <!-- Add / Edit Stage Form Card -->
            <div class="p-4 bg-neutral-50 dark:bg-neutral-800/60 rounded-xl space-y-3 border border-neutral-200 dark:border-neutral-700">
                <h4 class="font-bold text-sm text-base-content">{{ $editingStageId ? 'Edit Stage' : 'Add New Stage' }}</h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="Stage Name" wire:model="stage_name" placeholder="e.g. Technical Feasibility" required />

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
                <h4 class="font-bold text-sm">Stages in {{ $this->pipeline->name }}</h4>
                <div class="space-y-2" x-data="{ draggedId: null, dropTargetId: null }">
                    @forelse($this->pipeline->stages as $stg)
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
    </x-card>
</div>
