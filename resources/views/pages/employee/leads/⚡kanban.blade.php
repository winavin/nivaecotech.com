<?php

use App\Enums\LeadPriority;
use App\Enums\LeadTemperature;
use App\Models\ClientBusiness;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Product;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Leads Kanban Board')] class extends Component {
    use Toast;

    public ?int $selectedTeamId = null;
    public ?int $activePipelineId = null;
    public string $search = '';

    // Quick Lead Form Modal State
    public bool $leadModal = false;
    public ?int $editingLeadId = null;
    public ?int $pipeline_stage_id = null;

    public string $name = '';
    public ?int $client_business_id = null;
    public ?int $product_id = null;
    public ?int $project_id = null;
    public ?int $assigned_user_id = null;
    public string $temperature = 'warm';
    public string $priority = 'medium';
    public ?float $estimated_value = null;
    public ?float $size = null;
    public string $location = '';
    public string $description = '';

    public function mount(): void
    {
        $this->selectedTeamId = session('current_team_id') ?? auth()->user()?->currentTeam?->id;
        if (! $this->selectedTeamId) {
            $firstTeam = auth()->user()?->teams()->orderBy('name')->first();
            if ($firstTeam) {
                $this->selectedTeamId = $firstTeam->id;
            }
        }

        $this->selectDefaultPipeline();
    }

    #[On('team-changed')]
    public function handleTeamChanged(?int $teamId = null): void
    {
        $this->selectedTeamId = $teamId;
        $this->selectDefaultPipeline();
    }

    public function updatedSelectedTeamId(): void
    {
        $this->selectDefaultPipeline();
    }

    private function selectDefaultPipeline(): void
    {
        $pipelines = $this->pipelinesList;

        $default = $pipelines->firstWhere('is_default', true) ?? $pipelines->first();
        $this->activePipelineId = $default?->id;
    }

    public function moveLeadStage(int $leadId, int $newStageId): void
    {
        $lead = Lead::findOrFail($leadId);
        $oldStageId = $lead->pipeline_stage_id;

        if ($oldStageId === $newStageId) {
            return;
        }

        $newStage = PipelineStage::findOrFail($newStageId);

        $lead->pipeline_stage_id = $newStage->id;

        if ($newStage->is_won) {
            $lead->won_at = now();
            $lead->lost_at = null;
        } elseif ($newStage->is_lost) {
            $lead->lost_at = now();
            $lead->won_at = null;
        }

        $lead->save();

        $this->success("Moved lead '{$lead->name}' to stage '{$newStage->name}'.");
    }

    public function openCreateLeadModal(?int $stageId = null): void
    {
        $this->resetLeadForm();
        if ($stageId) {
            $this->pipeline_stage_id = $stageId;
        } else {
            $this->pipeline_stage_id = $this->activePipeline?->stages->first()?->id;
        }
        $this->leadModal = true;
    }

    public function openEditLeadModal(int $leadId): void
    {
        $this->resetLeadForm();
        $lead = Lead::findOrFail($leadId);

        $this->editingLeadId = $lead->id;
        $this->pipeline_stage_id = $lead->pipeline_stage_id;
        $this->name = $lead->name;
        $this->client_business_id = $lead->client_business_id;
        $this->product_id = $lead->product_id;
        $this->project_id = $lead->project_id;
        $this->assigned_user_id = $lead->assigned_user_id;
        $this->temperature = $lead->temperature?->value ?? 'warm';
        $this->priority = $lead->priority?->value ?? 'medium';
        $this->estimated_value = $lead->estimated_value ? (float) $lead->estimated_value : null;
        $this->size = $lead->size ? (float) $lead->size : null;
        $this->location = $lead->location ?? '';
        $this->description = $lead->description ?? '';

        $this->leadModal = true;
    }

    public function saveLead(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'pipeline_stage_id' => 'required|exists:pipeline_stages,id',
            'client_business_id' => 'nullable|exists:client_businesses,id',
            'product_id' => 'nullable|exists:products,id',
            'project_id' => 'nullable|exists:projects,id',
            'assigned_user_id' => 'nullable|exists:users,id',
            'temperature' => 'required|string',
            'priority' => 'required|string',
            'estimated_value' => 'nullable|numeric|min:0',
            'size' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Lead::updateOrCreate(
            ['id' => $this->editingLeadId],
            [
                'name' => $this->name,
                'pipeline_id' => $this->activePipelineId,
                'pipeline_stage_id' => $this->pipeline_stage_id,
                'client_business_id' => $this->client_business_id ?: null,
                'product_id' => $this->product_id ?: null,
                'project_id' => $this->project_id ?: null,
                'assigned_user_id' => $this->assigned_user_id ?: auth()->id(),
                'temperature' => $this->temperature,
                'priority' => $this->priority,
                'estimated_value' => $this->estimated_value,
                'size' => $this->size,
                'location' => $this->location ?: null,
                'description' => $this->description ?: null,
            ]
        );

        $isEdit = (bool) $this->editingLeadId;
        $this->leadModal = false;
        $this->resetLeadForm();
        $this->success($isEdit ? 'Lead updated.' : 'Lead added to Kanban.');
    }

    public function deleteLead(int $leadId): void
    {
        $lead = Lead::findOrFail($leadId);
        $name = $lead->name;
        $lead->delete();
        $this->success("Lead '{$name}' deleted.");
    }

    private function resetLeadForm(): void
    {
        $this->editingLeadId = null;
        $this->pipeline_stage_id = null;
        $this->name = '';
        $this->client_business_id = null;
        $this->product_id = null;
        $this->project_id = null;
        $this->assigned_user_id = null;
        $this->temperature = 'warm';
        $this->priority = 'medium';
        $this->estimated_value = null;
        $this->size = null;
        $this->location = '';
        $this->description = '';
        $this->resetValidation();
    }

    #[Computed]
    public function activePipeline()
    {
        if (! $this->activePipelineId) {
            return null;
        }

        return Pipeline::with(['department', 'stages' => function ($q) {
            $q->orderBy('sort_order');
        }])->find($this->activePipelineId);
    }

    #[Computed]
    public function leadsByStage(): \Illuminate\Support\Collection
    {
        if (! $this->activePipelineId) {
            return collect();
        }

        return Lead::where('pipeline_id', $this->activePipelineId)
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            })
            ->with(['clientBusiness', 'project', 'assignedUser'])
            ->orderBy('position')
            ->get()
            ->groupBy('pipeline_stage_id');
    }

    public function getStageLeads(int $stageId): \Illuminate\Support\Collection
    {
        return $this->leadsByStage->get($stageId, collect());
    }

    #[Computed]
    public function teamsList(): \Illuminate\Database\Eloquent\Collection
    {
        return auth()->user()?->teams()->orderBy('name')->get()
            ?? new \Illuminate\Database\Eloquent\Collection;
    }

    #[Computed]
    public function pipelinesList(): \Illuminate\Database\Eloquent\Collection
    {
        $query = Pipeline::where('is_active', true);

        if ($this->selectedTeamId) {
            $team = Team::find($this->selectedTeamId);
            if ($team?->department_id) {
                $query->where('department_id', $team->department_id);
            }
        }

        return $query->orderBy('name')->get();
    }

    #[Computed]
    public function pipelineStats(): array
    {
        if (! $this->activePipelineId) {
            return ['total_leads' => 0, 'total_value' => 0, 'weighted_value' => 0];
        }

        $leads = Lead::where('pipeline_id', $this->activePipelineId)->with('stage')->get();
        $totalLeads = $leads->count();
        $totalValue = $leads->sum('estimated_value');

        $weightedValue = $leads->reduce(function ($carry, $lead) {
            $prob = $lead->stage?->probability ?? 0;

            return $carry + (($lead->estimated_value ?? 0) * ($prob / 100));
        }, 0);

        return [
            'total_leads' => $totalLeads,
            'total_value' => $totalValue,
            'weighted_value' => $weightedValue,
        ];
    }

    #[Computed]
    public function clientBusinessesList(): \Illuminate\Database\Eloquent\Collection
    {
        return ClientBusiness::orderBy('name')->get();
    }

    #[Computed]
    public function productsList()
    {
        $userId = $this->assigned_user_id ?: auth()->id();
        $user = $userId ? User::with('teams')->find($userId) : null;
        $userTeamIds = $user ? $user->teams->pluck('id')->toArray() : [];

        $associatedProductIds = !empty($userTeamIds)
            ? Product::whereHas('teams', fn ($q) => $q->whereIn('teams.id', $userTeamIds))->pluck('id')->toArray()
            : [];

        return Product::all()->map(function ($p) use ($associatedProductIds) {
            $p->is_priority = in_array($p->id, $associatedProductIds);

            return $p;
        })->sortBy(function ($p) {
            return [$p->is_priority ? 0 : 1, $p->name];
        })->values();
    }

    #[Computed]
    public function projectsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Project::orderBy('name')->get();
    }

    #[Computed]
    public function usersList(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <!-- 1. Numbers / KPI Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm py-3 px-4">
            <span class="text-xs uppercase font-bold text-gray-400 block tracking-wider">Total Deals</span>
            <span class="text-2xl font-extrabold text-base-content">{{ $this->pipelineStats['total_leads'] }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm py-3 px-4">
            <span class="text-xs uppercase font-bold text-gray-400 block tracking-wider">Pipeline Value</span>
            <span class="text-2xl font-extrabold text-emerald-600">₹{{ number_format($this->pipelineStats['total_value'], 2) }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm py-3 px-4">
            <span class="text-xs uppercase font-bold text-gray-400 block tracking-wider">Weighted Forecast</span>
            <span class="text-2xl font-extrabold text-amber-600">₹{{ number_format($this->pipelineStats['weighted_value'], 2) }}</span>
        </x-card>
    </div>

    <!-- 2. Filters Row -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-base-100 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
        <div class="flex flex-wrap items-center gap-3 flex-1 min-w-[280px]">
            <div class="w-52">
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Current Team</label>
                <select wire:model.live="selectedTeamId" class="select select-bordered select-sm w-full font-semibold text-xs text-primary">
                    <option value="">-- All Teams --</option>
                    @foreach($this->teamsList as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-56">
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Workflow Pipeline</label>
                <select wire:model.live="activePipelineId" class="select select-bordered select-sm w-full font-semibold text-xs text-primary">
                    @forelse($this->pipelinesList as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @empty
                        <option value="" disabled>No pipelines available</option>
                    @endforelse
                </select>
            </div>

            <div class="w-64">
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Search Lead</label>
                <x-input wire:model.live.debounce.300ms="search" placeholder="Search leads..." icon="o-magnifying-glass" class="input-sm text-xs" />
            </div>
        </div>

        <div class="flex items-center gap-2 self-end">
            <x-button label="Table View" icon="o-table-cells" class="btn-sm btn-outline btn-primary" :link="route('leads.index')" wire:navigate />
            <x-button label="New Lead" icon="o-plus" class="btn-sm btn-primary" :link="route('leads.create', ['pipeline_id' => $activePipelineId])" wire:navigate />
        </div>
    </div>

    <!-- 3. Kanban Board Columns Container -->
    @if($this->activePipeline)
        <div class="flex items-start gap-4 overflow-x-auto pb-6 min-h-[650px]">
            @foreach($this->activePipeline->stages as $stage)
                <div class="w-80 shrink-0 bg-neutral-100/70 dark:bg-neutral-900/60 border border-neutral-200 dark:border-neutral-800 rounded-2xl p-3 flex flex-col max-h-[700px]">
                    <!-- Stage Header -->
                    <div class="pb-2 mb-3 border-b-2 flex items-center justify-between" style="border-color: {{ $stage->color }};">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-extrabold text-sm text-base-content">{{ $stage->name }}</h4>
                                <span class="badge badge-sm font-bold" style="background-color: {{ $stage->color }}25; color: {{ $stage->color }};">
                                    {{ $this->getStageLeads($stage->id)->count() }}
                                </span>
                            </div>
                            <span class="text-[10px] text-gray-500 font-medium">₹{{ number_format($this->getStageLeads($stage->id)->sum('estimated_value'), 0) }} • {{ $stage->probability }}% win rate</span>
                        </div>

                        <x-button icon="o-plus" class="btn-xs btn-ghost text-primary" :link="route('leads.create', ['pipeline_id' => $activePipelineId, 'stage_id' => $stage->id])" wire:navigate title="Add lead to {{ $stage->name }}" />
                    </div>

                    <!-- Column Cards List -->
                    <div class="space-y-3 overflow-y-auto pr-1 flex-1">
                        @forelse($this->getStageLeads($stage->id) as $lead)
                            <div class="bg-base-100 border border-neutral-200 dark:border-neutral-700 rounded-xl p-3 shadow-sm hover:shadow-md transition-shadow space-y-2 relative group">
                                <div class="flex items-start justify-between gap-1">
                                    <h5 class="font-bold text-xs text-base-content line-clamp-2" title="{{ $lead->name }}">
                                        {{ $lead->name }}
                                    </h5>
                                    
                                    <div class="flex items-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <x-button icon="o-pencil" class="btn-xs btn-ghost text-primary p-0.5 h-auto" wire:click="openEditLeadModal({{ $lead->id }})" />
                                        <x-button icon="o-trash" class="btn-xs btn-ghost text-error p-0.5 h-auto" wire:click="deleteLead({{ $lead->id }})" wire:confirm="Delete lead '{{ $lead->name }}'?" />
                                    </div>
                                </div>

                                @if($lead->clientBusiness)
                                    <div class="text-[11px] text-gray-500 flex items-center gap-1">
                                        <x-icon name="o-building-office" class="w-3 h-3 text-gray-400 shrink-0" />
                                        <span class="truncate">{{ $lead->clientBusiness->name }}</span>
                                    </div>
                                @endif

                                @if($lead->project)
                                    <div class="inline-block">
                                        <span class="badge badge-info badge-xs font-mono font-semibold">
                                            {{ $lead->project->code }}
                                        </span>
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-neutral-200/60 dark:border-neutral-700/60 flex items-center justify-between text-[11px]">
                                    <div>
                                        <span class="font-bold text-emerald-600">₹{{ number_format($lead->estimated_value ?? 0, 0) }}</span>
                                        @if($lead->size)
                                            <span class="text-[10px] text-gray-400 block">{{ $lead->size }} kWp</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-1">
                                        @if($lead->temperature)
                                            <span class="badge badge-xs badge-{{ $lead->temperature->color() }}">
                                                {{ $lead->temperature->label() }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Stage Transition Quick Move Controls -->
                                <div class="pt-1.5 flex items-center justify-between border-t border-dashed border-neutral-200 dark:border-neutral-800 text-[10px]">
                                    <label class="text-gray-400">Move stage:</label>
                                    <select wire:change="moveLeadStage({{ $lead->id }}, $event.target.value)" class="select select-ghost select-xs text-[10px] p-0 h-6">
                                        @foreach($this->activePipeline->stages as $stgOpt)
                                            <option value="{{ $stgOpt->id }}" @if($stgOpt->id === $stage->id) selected @endif>
                                                {{ $stgOpt->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-gray-400 italic border border-dashed border-neutral-200 dark:border-neutral-800 rounded-xl">
                                No leads in {{ $stage->name }}
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-card class="text-center py-12 text-gray-500 border border-neutral-200 dark:border-neutral-700">
            <p>Please select an active pipeline to display Kanban board stages.</p>
        </x-card>
    @endif

    <!-- Quick Lead Modal -->
    <x-modal wire:model="leadModal" title="{{ $editingLeadId ? 'Edit Lead Opportunity' : 'Create Kanban Lead Opportunity' }}" class="max-w-2xl">
        <div class="space-y-4">
            <x-input label="Lead / Deal Name" wire:model="name" placeholder="e.g. 1MW Commercial Solar Project" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Target Stage <span class="text-error">*</span></label>
                    <select wire:model="pipeline_stage_id" class="select select-bordered w-full" required>
                        @foreach($this->activePipeline?->stages ?? [] as $stg)
                            <option value="{{ $stg->id }}">{{ $stg->name }} ({{ $stg->probability }}%)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Client Business</label>
                    <select wire:model="client_business_id" class="select select-bordered w-full">
                        <option value="">-- Select Client --</option>
                        @foreach($this->clientBusinessesList as $cb)
                            <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Connect to Project</label>
                    <select wire:model="project_id" class="select select-bordered w-full">
                        <option value="">-- Select Project --</option>
                        @foreach($this->projectsList as $prj)
                            <option value="{{ $prj->id }}">{{ $prj->code }} - {{ $prj->name }}</option>
                        @endforeach
                    </select>
                </div>

                <x-input label="Estimated Value (₹)" type="number" step="0.01" wire:model="estimated_value" placeholder="e.g. 1500000" />
                <x-input label="Capacity (kWp)" type="number" step="0.01" wire:model="size" placeholder="e.g. 250" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Temperature</label>
                    <select wire:model="temperature" class="select select-bordered w-full">
                        @foreach(App\Enums\LeadTemperature::cases() as $temp)
                            <option value="{{ $temp->value }}">{{ $temp->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Priority</label>
                    <select wire:model="priority" class="select select-bordered w-full">
                        @foreach(App\Enums\LeadPriority::cases() as $prio)
                            <option value="{{ $prio->value }}">{{ $prio->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Assigned Representative</label>
                    <select wire:model="assigned_user_id" class="select select-bordered w-full">
                        <option value="">-- Select User --</option>
                        @foreach($this->usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-textarea label="Notes & Details" wire:model="description" placeholder="Lead details..." rows="2" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('leadModal', false)" />
            <x-button label="{{ $editingLeadId ? 'Update Lead' : 'Create Lead' }}" class="btn-primary" wire:click="saveLead" />
        </x-slot:actions>
    </x-modal>
</div>
