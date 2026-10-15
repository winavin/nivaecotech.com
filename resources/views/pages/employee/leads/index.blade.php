<?php

use App\Enums\LeadPriority;
use App\Enums\LeadTemperature;
use App\Models\ClientBusiness;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Product;
use App\Models\Project;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Leads Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public ?int $pipelineFilter = null;
    public ?int $stageFilter = null;
    public ?int $projectFilter = null;
    public ?int $clientBusinessFilter = null;
    public string $temperatureFilter = '';
    public string $priorityFilter = '';

    // Lead Form Modal State
    public bool $leadModal = false;
    public ?int $editingLeadId = null;

    public ?int $pipeline_id = null;
    public ?int $pipeline_stage_id = null;
    public ?int $client_business_id = null;
    public ?int $product_id = null;
    public ?int $project_id = null;
    public ?int $assigned_user_id = null;

    public string $name = '';
    public string $description = '';
    public string $temperature = 'warm';
    public string $priority = 'medium';
    public ?float $size = null;
    public string $location = '';
    public ?float $estimated_value = null;
    public string $source = '';
    public ?string $expected_close_date = null;
    public ?string $won_at = null;
    public ?string $lost_at = null;
    public string $lost_reason = '';

    public function mount(): void
    {
        $defaultPipeline = Pipeline::where('is_default', true)->first() ?? Pipeline::first();
        if ($defaultPipeline) {
            $this->pipeline_id = $defaultPipeline->id;
            $this->pipeline_stage_id = $defaultPipeline->stages()->first()?->id;
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPipelineFilter(): void
    {
        $this->stageFilter = null;
        $this->resetPage();
    }

    public function updatedPipelineId(?int $val): void
    {
        if ($val) {
            $p = Pipeline::with('stages')->find($val);
            $this->pipeline_stage_id = $p?->stages->first()?->id;
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $defaultPipeline = Pipeline::where('is_default', true)->first() ?? Pipeline::first();
        if ($defaultPipeline) {
            $this->pipeline_id = $defaultPipeline->id;
            $this->pipeline_stage_id = $defaultPipeline->stages()->first()?->id;
        }
        $this->leadModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetForm();
        $lead = Lead::findOrFail($id);

        $this->editingLeadId = $lead->id;
        $this->pipeline_id = $lead->pipeline_id;
        $this->pipeline_stage_id = $lead->pipeline_stage_id;
        $this->client_business_id = $lead->client_business_id;
        $this->product_id = $lead->product_id;
        $this->project_id = $lead->project_id;
        $this->assigned_user_id = $lead->assigned_user_id;

        $this->name = $lead->name;
        $this->description = $lead->description ?? '';
        $this->temperature = $lead->temperature?->value ?? 'warm';
        $this->priority = $lead->priority?->value ?? 'medium';
        $this->size = $lead->size ? (float) $lead->size : null;
        $this->location = $lead->location ?? '';
        $this->estimated_value = $lead->estimated_value ? (float) $lead->estimated_value : null;
        $this->source = $lead->source ?? '';
        $this->expected_close_date = $lead->expected_close_date?->format('Y-m-d');
        $this->won_at = $lead->won_at?->format('Y-m-d\TH:i');
        $this->lost_at = $lead->lost_at?->format('Y-m-d\TH:i');
        $this->lost_reason = $lead->lost_reason ?? '';

        $this->leadModal = true;
    }

    public function saveLead(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'pipeline_id' => 'required|exists:pipelines,id',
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
            'source' => 'nullable|string|max:255',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
            'lost_reason' => 'nullable|string',
        ]);

        $stage = PipelineStage::find($this->pipeline_stage_id);

        $wonAt = $this->won_at ?: ($stage?->is_won ? now() : null);
        $lostAt = $this->lost_at ?: ($stage?->is_lost ? now() : null);

        Lead::updateOrCreate(
            ['id' => $this->editingLeadId],
            [
                'name' => $this->name,
                'pipeline_id' => $this->pipeline_id,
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
                'source' => $this->source ?: null,
                'expected_close_date' => $this->expected_close_date ?: null,
                'description' => $this->description ?: null,
                'won_at' => $wonAt,
                'lost_at' => $lostAt,
                'lost_reason' => $this->lost_reason ?: null,
            ]
        );

        $isEdit = (bool) $this->editingLeadId;
        $this->leadModal = false;
        $this->resetForm();
        $this->success($isEdit ? 'Lead updated successfully.' : 'Lead created successfully.');
    }

    public function deleteLead(int $id): void
    {
        $lead = Lead::findOrFail($id);
        $name = $lead->name;
        $lead->delete();
        $this->success("Lead '{$name}' deleted successfully.");
    }

    private function resetForm(): void
    {
        $this->editingLeadId = null;
        $this->name = '';
        $this->description = '';
        $this->temperature = 'warm';
        $this->priority = 'medium';
        $this->size = null;
        $this->location = '';
        $this->estimated_value = null;
        $this->source = '';
        $this->expected_close_date = null;
        $this->won_at = null;
        $this->lost_at = null;
        $this->lost_reason = '';
        $this->client_business_id = null;
        $this->product_id = null;
        $this->project_id = null;
        $this->assigned_user_id = null;
        $this->resetValidation();
    }

    #[Computed]
    public function leads()
    {
        return Lead::query()
            ->with(['pipeline', 'stage', 'clientBusiness', 'product', 'project', 'assignedUser'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('location', 'like', '%'.$this->search.'%')
                    ->orWhere('source', 'like', '%'.$this->search.'%');
            })
            ->when($this->pipelineFilter, fn ($q) => $q->where('pipeline_id', $this->pipelineFilter))
            ->when($this->stageFilter, fn ($q) => $q->where('pipeline_stage_id', $this->stageFilter))
            ->when($this->projectFilter, fn ($q) => $q->where('project_id', $this->projectFilter))
            ->when($this->clientBusinessFilter, fn ($q) => $q->where('client_business_id', $this->clientBusinessFilter))
            ->when($this->temperatureFilter, fn ($q) => $q->where('temperature', $this->temperatureFilter))
            ->when($this->priorityFilter, fn ($q) => $q->where('priority', $this->priorityFilter))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function pipelinesList(): \Illuminate\Database\Eloquent\Collection
    {
        return Pipeline::where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function formStagesList(): \Illuminate\Database\Eloquent\Collection
    {
        if (! $this->pipeline_id) {
            return new \Illuminate\Database\Eloquent\Collection;
        }

        return PipelineStage::where('pipeline_id', $this->pipeline_id)->orderBy('sort_order')->get();
    }

    #[Computed]
    public function filterStagesList(): \Illuminate\Database\Eloquent\Collection
    {
        if (! $this->pipelineFilter) {
            return new \Illuminate\Database\Eloquent\Collection;
        }

        return PipelineStage::where('pipeline_id', $this->pipelineFilter)->orderBy('sort_order')->get();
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
    <x-header title="Leads & Pipeline Opportunities" subtitle="Track inbound solar inquiries, deal stages, client assignments, and expected revenue." separator>
        <x-slot:actions>
            <x-button label="Kanban Board" icon="o-view-columns" class="btn-outline btn-primary" :link="route('leads.kanban')" wire:navigate />
            <x-button label="New Lead" icon="o-plus" class="btn-primary" :link="route('leads.create')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <!-- Filters Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <x-input icon="o-magnifying-glass" placeholder="Search lead name, location, source..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>

            <div>
                <select wire:model.live="pipelineFilter" class="select select-bordered w-full text-xs">
                    <option value="">All Pipelines</option>
                    @foreach($this->pipelinesList as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="stageFilter" class="select select-bordered w-full text-xs" @if(!$pipelineFilter) disabled @endif>
                    <option value="">All Stages</option>
                    @foreach($this->filterStagesList as $stg)
                        <option value="{{ $stg->id }}">{{ $stg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="clientBusinessFilter" class="select select-bordered w-full text-xs">
                    <option value="">All Clients</option>
                    @foreach($this->clientBusinessesList as $cb)
                        <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="projectFilter" class="select select-bordered w-full text-xs">
                    <option value="">All Projects</option>
                    @foreach($this->projectsList as $prj)
                        <option value="{{ $prj->id }}">{{ $prj->code }} - {{ $prj->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-card>

    <!-- Leads Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Lead & Client</th>
                        <th>Pipeline & Stage</th>
                        <th>Project & Product</th>
                        <th>Value & Capacity</th>
                        <th>Priority & Temp</th>
                        <th>Assigned To</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->leads as $lead)
                        <tr onclick="Livewire.navigate('{{ route('leads.show', $lead->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td>
                                <div>
                                    <a href="{{ route('leads.show', $lead->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                        {{ $lead->name }}
                                    </a>
                                    @if($lead->clientBusiness)
                                        <span class="text-gray-400 block text-[11px]">{{ $lead->clientBusiness->name }}</span>
                                    @else
                                        <span class="text-gray-400 italic block text-[11px]">No Client Business</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <div>
                                    <span class="font-medium text-neutral-700 dark:text-neutral-300 block">{{ $lead->pipeline?->name ?? 'N/A' }}</span>
                                    <span class="badge badge-xs font-semibold mt-1" style="background-color: {{ $lead->stage?->color ?? '#3b82f6' }}20; color: {{ $lead->stage?->color ?? '#3b82f6' }};">
                                        {{ $lead->stage?->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div>
                                    @if($lead->project)
                                        <span class="font-semibold text-info block truncate max-w-xs">
                                            {{ $lead->project->code }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic block">No Project</span>
                                    @endif

                                    @if($lead->product)
                                        <span class="text-[11px] text-gray-500 block truncate max-w-xs">{{ $lead->product->name }}</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <div>
                                    @if($lead->estimated_value)
                                        <span class="font-extrabold text-emerald-600 block">₹{{ number_format($lead->estimated_value, 2) }}</span>
                                    @else
                                        <span class="text-gray-400 italic block">₹0.00</span>
                                    @endif

                                    @if($lead->size)
                                        <span class="text-[11px] font-medium text-amber-600 block">{{ $lead->size }} kWp</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <div class="space-y-1">
                                    @if($lead->temperature)
                                        <span class="badge badge-sm badge-{{ $lead->temperature->color() }} capitalize">
                                            {{ $lead->temperature->label() }}
                                        </span>
                                    @endif

                                    @if($lead->priority)
                                        <span class="badge badge-sm badge-outline capitalize block">
                                            {{ $lead->priority->label() }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                    {{ $lead->assignedUser?->name ?? 'Unassigned' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
                                <x-icon name="o-funnel" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-base font-semibold">No leads found</p>
                                <p class="text-xs text-gray-400 mt-1">Try adjusting your filters or click "New Lead" to create a deal opportunity.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->leads->links() }}
    </div>

    <!-- Create / Edit Lead Modal -->
    <x-modal wire:model="leadModal" title="{{ $editingLeadId ? 'Edit Lead Opportunity' : 'Create New Lead Opportunity' }}" class="max-w-4xl">
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Lead / Deal Name" wire:model="name" placeholder="e.g. 500kWp Rooftop EPC - Apex Infra" required />

                <div>
                    <label class="block text-sm font-medium mb-1">Target Pipeline <span class="text-error">*</span></label>
                    <select wire:model.live="pipeline_id" class="select select-bordered w-full" required>
                        <option value="">-- Select Pipeline --</option>
                        @foreach($this->pipelinesList as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Pipeline Stage <span class="text-error">*</span></label>
                    <select wire:model="pipeline_stage_id" class="select select-bordered w-full" required>
                        <option value="">-- Select Stage --</option>
                        @foreach($this->formStagesList as $stg)
                            <option value="{{ $stg->id }}">{{ $stg->name }} ({{ $stg->probability }}%)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Client Business</label>
                    <select wire:model="client_business_id" class="select select-bordered w-full">
                        <option value="">-- Select Client Business --</option>
                        @foreach($this->clientBusinessesList as $cb)
                            <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Product / Equipment</label>
                    <select wire:model="product_id" class="select select-bordered w-full">
                        <option value="">-- Select Product --</option>
                        @foreach($this->productsList as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->is_priority ? '★ ' . $prod->name . ' (Priority)' : $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Connect to Project</label>
                    <select wire:model="project_id" class="select select-bordered w-full">
                        <option value="">-- Select Solar Project --</option>
                        @foreach($this->projectsList as $prj)
                            <option value="{{ $prj->id }}">{{ $prj->code }} - {{ $prj->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Assigned Representative</label>
                    <select wire:model="assigned_user_id" class="select select-bordered w-full">
                        <option value="">-- Select User --</option>
                        @foreach($this->usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Lead Temperature</label>
                    <select wire:model="temperature" class="select select-bordered w-full">
                        @foreach(App\Enums\LeadTemperature::cases() as $temp)
                            <option value="{{ $temp->value }}">{{ $temp->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Priority</label>
                    <select wire:model="priority" class="select select-bordered w-full">
                        @foreach(App\Enums\LeadPriority::cases() as $prio)
                            <option value="{{ $prio->value }}">{{ $prio->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <x-input label="Estimated Value (₹)" type="number" step="0.01" wire:model="estimated_value" placeholder="e.g. 2500000" />
                <x-input label="System Capacity (kWp)" type="number" step="0.01" wire:model="size" placeholder="e.g. 500" />
                <x-input label="Target Location" wire:model="location" placeholder="e.g. Ahmedabad, Gujarat" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Lead Source" wire:model="source" placeholder="e.g. Website Inbound / Trade Fair / Referral" />
                <x-input label="Expected Close Date" type="date" wire:model="expected_close_date" />
            </div>

            <x-textarea label="Lead Notes & Technical Requirements" wire:model="description" placeholder="Roof type, discom connection details, transformer specs..." rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('leadModal', false)" />
            <x-button label="{{ $editingLeadId ? 'Update Lead' : 'Create Lead' }}" class="btn-primary" wire:click="saveLead" />
        </x-slot:actions>
    </x-modal>
</div>
