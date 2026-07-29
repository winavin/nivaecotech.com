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

new #[Title('Create Pipeline')] class extends Component {
    use Toast;

    public string $name = '';
    public string $type = 'sales';
    public ?int $department_id = null;
    public string $description = '';
    public bool $is_default = false;
    public bool $is_active = true;
    public bool $hasProjects = false;
    public array $selectedProjectIds = [];

    // Custom Initial Stages List
    public array $initialStages = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can create pipelines.');

        // Pre-populate with standard initial stages
        $this->initialStages = [
            ['name' => 'Lead / Qualification', 'color' => '#3b82f6', 'probability' => 20, 'is_won' => false, 'is_lost' => false],
            ['name' => 'Proposal & Estimate', 'color' => '#8b5cf6', 'probability' => 50, 'is_won' => false, 'is_lost' => false],
            ['name' => 'Negotiation / Review', 'color' => '#f59e0b', 'probability' => 80, 'is_won' => false, 'is_lost' => false],
            ['name' => 'Closed Won', 'color' => '#10b981', 'probability' => 100, 'is_won' => true, 'is_lost' => false],
            ['name' => 'Closed Lost', 'color' => '#ef4444', 'probability' => 0, 'is_won' => false, 'is_lost' => true],
        ];

        // Select first department by default if available
        $firstDept = Department::orderBy('name')->first();
        if ($firstDept) {
            $this->department_id = $firstDept->id;
        }
    }

    public function addStage(): void
    {
        $this->initialStages[] = [
            'name' => '',
            'color' => '#3b82f6',
            'probability' => 50,
            'is_won' => false,
            'is_lost' => false,
        ];
    }

    public function removeStage(int $index): void
    {
        if (count($this->initialStages) > 1) {
            unset($this->initialStages[$index]);
            $this->initialStages = array_values($this->initialStages);
        } else {
            $this->error('At least one initial stage is required.');
        }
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
            'initialStages' => 'required|array|min:1',
            'initialStages.*.name' => 'required|string|max:255',
            'initialStages.*.color' => 'required|string|max:20',
            'initialStages.*.probability' => 'required|integer|min:0|max:100',
        ]);

        if ($this->is_default) {
            Pipeline::query()->update(['is_default' => false]);
        }

        $pipeline = Pipeline::create([
            'name' => $this->name,
            'type' => $this->type,
            'department_id' => $this->department_id,
            'description' => $this->description ?: null,
            'is_default' => $this->is_default,
            'is_active' => $this->is_active,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        if ($this->hasProjects && ! empty($this->selectedProjectIds)) {
            $pipeline->projects()->sync($this->selectedProjectIds);
        }

        foreach ($this->initialStages as $order => $stageData) {
            PipelineStage::create([
                'pipeline_id' => $pipeline->id,
                'name' => trim($stageData['name']),
                'slug' => Str::slug($stageData['name']),
                'color' => $stageData['color'] ?? '#3b82f6',
                'probability' => (int) $stageData['probability'],
                'sort_order' => $order + 1,
                'is_won' => (bool) ($stageData['is_won'] ?? false),
                'is_lost' => (bool) ($stageData['is_lost'] ?? false),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
        }

        $this->success('Pipeline created successfully.');
        $this->redirect(route('pipelines.show', $pipeline->id), navigate: true);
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
    <x-header title="Create New Pipeline" subtitle="Set up a new workflow pipeline with associated department, connected projects, and initial deal stages." separator>
        <x-slot:actions>
            <x-button label="Back to Pipelines" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('pipelines.index')" wire:navigate />
            <x-button label="Create Pipeline" icon="o-check" class="btn-primary btn-sm" wire:click="savePipeline" />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Pipeline Form Card -->
        <x-card title="Pipeline Details" subtitle="General settings and target department" class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700">
            <div class="space-y-4">
                <x-input label="Pipeline Name" wire:model="name" placeholder="e.g. Utility Solar EPC Sales" required />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Associated Department <span class="text-error">*</span></label>
                        <select wire:model="department_id" class="select select-bordered w-full text-sm" required>
                            <option value="">-- Select Department --</option>
                            @foreach($this->departmentsList as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Pipeline Type <span class="text-error">*</span></label>
                        <select wire:model="type" class="select select-bordered w-full text-sm" required>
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
                        <div class="grid grid-cols-1 gap-2 max-h-44 overflow-y-auto p-2 border border-neutral-200 dark:border-neutral-700 rounded-lg">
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

                <x-textarea label="Pipeline Description" wire:model="description" placeholder="Provide details on when and how this pipeline should be utilized..." rows="3" />

                <div class="flex items-center gap-6 pt-3 border-t border-neutral-200 dark:border-neutral-700">
                    <label class="flex items-center gap-2 cursor-pointer text-sm">
                        <input type="checkbox" wire:model="is_default" class="toggle toggle-primary" />
                        <span class="font-medium">Set as System Default Pipeline</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-sm">
                        <input type="checkbox" wire:model="is_active" class="toggle toggle-success" />
                        <span class="font-medium">Active Pipeline</span>
                    </label>
                </div>
            </div>

            <x-slot:actions>
                <x-button label="Save & Create Pipeline" class="btn-primary" wire:click="savePipeline" icon="o-check" />
            </x-slot:actions>
        </x-card>

        <!-- Initial Stages Builder Card -->
        <x-card title="Initial Stages Setup" subtitle="Define default stage workflow for this pipeline" class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <div class="space-y-3 max-h-[500px] overflow-y-auto pr-1">
                @foreach($initialStages as $index => $stage)
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-800/60 rounded-xl border border-neutral-200 dark:border-neutral-700 space-y-2 relative">
                        <div class="flex items-center justify-between gap-2">
                            <span class="badge badge-neutral badge-xs font-semibold">Stage {{ $index + 1 }}</span>
                            @if(count($initialStages) > 1)
                                <button type="button" wire:click="removeStage({{ $index }})" class="text-error hover:text-error/80 text-xs font-bold" title="Remove stage">
                                    &times; Remove
                                </button>
                            @endif
                        </div>

                        <x-input label="Stage Name" wire:model="initialStages.{{ $index }}.name" placeholder="Stage Name" required />

                        <div class="grid grid-cols-2 gap-2 items-center">
                            <div>
                                <label class="block text-[11px] font-medium mb-1">Color</label>
                                <div class="flex items-center gap-1">
                                    <input type="color" wire:model="initialStages.{{ $index }}.color" class="w-8 h-8 rounded border cursor-pointer shrink-0" />
                                    <x-input wire:model="initialStages.{{ $index }}.color" placeholder="#3b82f6" class="w-full text-xs" />
                                </div>
                            </div>
                            <div>
                                <x-input label="Win Prob. (%)" type="number" min="0" max="100" wire:model="initialStages.{{ $index }}.probability" placeholder="50" required />
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-1">
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs">
                                <input type="checkbox" wire:model="initialStages.{{ $index }}.is_won" class="checkbox checkbox-xs checkbox-success" />
                                <span>Won Stage</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs">
                                <input type="checkbox" wire:model="initialStages.{{ $index }}.is_lost" class="checkbox checkbox-xs checkbox-error" />
                                <span>Lost Stage</span>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-button label="Add Stage Row" icon="o-plus" class="btn-outline btn-block btn-xs mt-3" wire:click="addStage" />
        </x-card>
    </div>
</div>
