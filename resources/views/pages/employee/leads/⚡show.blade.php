<?php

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
use Mary\Traits\Toast;

new #[Title('Lead Details')] class extends Component {
    use Toast;

    public Lead $lead;

    // Edit Modal State
    public bool $editModal = false;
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
    public string $lost_reason = '';

    public function mount(Lead $lead): void
    {
        $this->lead = $lead->load(['clientBusiness', 'pipeline', 'stage', 'product', 'project', 'assignedUser', 'chatRooms']);
    }

    public function openEditModal(): void
    {
        $this->pipeline_id = $this->lead->pipeline_id;
        $this->pipeline_stage_id = $this->lead->pipeline_stage_id;
        $this->client_business_id = $this->lead->client_business_id;
        $this->product_id = $this->lead->product_id;
        $this->project_id = $this->lead->project_id;
        $this->assigned_user_id = $this->lead->assigned_user_id;
        $this->name = $this->lead->name;
        $this->description = $this->lead->description ?? '';
        $this->temperature = $this->lead->temperature?->value ?? 'warm';
        $this->priority = $this->lead->priority?->value ?? 'medium';
        $this->size = $this->lead->size ? (float) $this->lead->size : null;
        $this->location = $this->lead->location ?? '';
        $this->estimated_value = $this->lead->estimated_value ? (float) $this->lead->estimated_value : null;
        $this->source = $this->lead->source ?? '';
        $this->expected_close_date = $this->lead->expected_close_date?->format('Y-m-d');
        $this->lost_reason = $this->lead->lost_reason ?? '';

        $this->editModal = true;
    }

    public function updateLead(): void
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
            'size' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'estimated_value' => 'nullable|numeric|min:0',
            'source' => 'nullable|string|max:255',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
            'lost_reason' => 'nullable|string',
        ]);

        $this->lead->update([
            'name' => $this->name,
            'pipeline_id' => $this->pipeline_id,
            'pipeline_stage_id' => $this->pipeline_stage_id,
            'client_business_id' => $this->client_business_id ?: null,
            'product_id' => $this->product_id ?: null,
            'project_id' => $this->project_id ?: null,
            'assigned_user_id' => $this->assigned_user_id ?: null,
            'temperature' => $this->temperature,
            'priority' => $this->priority,
            'size' => $this->size ?: null,
            'location' => $this->location ?: null,
            'estimated_value' => $this->estimated_value ?: null,
            'source' => $this->source ?: null,
            'expected_close_date' => $this->expected_close_date ?: null,
            'description' => $this->description ?: null,
            'lost_reason' => $this->lost_reason ?: null,
        ]);

        $this->lead->refresh()->load(['clientBusiness', 'pipeline', 'stage', 'product', 'project', 'assignedUser']);
        $this->editModal = false;
        $this->success('Lead updated successfully.');
    }

    public function deleteLead(): void
    {
        $name = $this->lead->name;
        $this->lead->delete();
        $this->success("Lead '{$name}' deleted successfully.");
        $this->redirect(route('leads.index'), navigate: true);
    }

    #[Computed]
    public function pipelinesList(): \Illuminate\Database\Eloquent\Collection
    {
        return Pipeline::orderBy('name')->get();
    }

    #[Computed]
    public function stagesList(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->pipeline_id) {
            return new \Illuminate\Database\Eloquent\Collection();
        }
        return PipelineStage::where('pipeline_id', $this->pipeline_id)->orderBy('sort_order')->get();
    }

    #[Computed]
    public function clientBusinessesList(): \Illuminate\Database\Eloquent\Collection
    {
        return ClientBusiness::orderBy('name')->get();
    }

    #[Computed]
    public function productsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::orderBy('name')->get();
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
    <x-header title="{{ $this->lead->name }}" subtitle="Lead / Pipeline Opportunity Overview" separator>
        <x-slot:actions>
            <x-button label="Back to Leads" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('leads.index')" wire:navigate />
            @if($this->lead->chatRooms->isNotEmpty())
                <x-button label="Lead Chat" icon="o-chat-bubble-left-right" class="btn-primary btn-sm" :link="route('chat.room', ['room' => $this->lead->chatRooms->first()->id])" />
            @endif
            <x-button label="Edit Lead" icon="o-pencil" class="btn-outline btn-primary btn-sm" wire:click="openEditModal" />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteLead" wire:confirm="Are you sure you want to delete lead '{{ $this->lead->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Lead Info -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-6">
            <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-4">
                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase">Current Pipeline Stage</span>
                    <h3 class="text-lg font-bold text-base-content flex items-center gap-2 mt-1">
                        <span>{{ $this->lead->pipeline?->name }}</span>
                        <x-badge label="{{ $this->lead->stage?->name }}" class="badge-primary" />
                    </h3>
                </div>
                <div class="text-right">
                    <span class="text-xs font-semibold text-gray-400 uppercase">Estimated Value</span>
                    <h3 class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">
                        ₹{{ number_format($this->lead->estimated_value ?? 0, 2) }}
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-3 bg-base-200/50 rounded-lg space-y-2">
                    <span class="text-gray-400 font-semibold uppercase block">Client Business</span>
                    @if($this->lead->clientBusiness)
                        <a href="{{ route('client-businesses.show', $this->lead->clientBusiness->id) }}" wire:navigate class="text-primary font-bold hover:underline flex items-center gap-1">
                            <x-icon name="o-building-office" class="w-4 h-4" />
                            <span>{{ $this->lead->clientBusiness->name }}</span>
                        </a>
                    @else
                        <span class="text-gray-400 italic">No Client Business attached</span>
                    @endif
                </div>

                <div class="p-3 bg-base-200/50 rounded-lg space-y-2">
                    <span class="text-gray-400 font-semibold uppercase block">Linked Solar Project</span>
                    @if($this->lead->project)
                        <a href="{{ route('projects.show', $this->lead->project->id) }}" wire:navigate class="text-info font-bold hover:underline flex items-center gap-1">
                            <x-icon name="o-bolt" class="w-4 h-4" />
                            <span>{{ $this->lead->project->code }} - {{ $this->lead->project->name }}</span>
                        </a>
                    @else
                        <span class="text-gray-400 italic">No Project attached</span>
                    @endif
                </div>

                <div class="p-3 bg-base-200/50 rounded-lg space-y-2">
                    <span class="text-gray-400 font-semibold uppercase block">Capacity / Size</span>
                    <span class="font-bold text-amber-600 dark:text-amber-400">
                        {{ $this->lead->size ? number_format($this->lead->size, 2) . ' kWp' : 'N/A' }}
                    </span>
                </div>

                <div class="p-3 bg-base-200/50 rounded-lg space-y-2">
                    <span class="text-gray-400 font-semibold uppercase block">Assigned Representative</span>
                    <span class="font-semibold text-base-content">
                        {{ $this->lead->assignedUser?->name ?? 'Unassigned' }}
                    </span>
                </div>
            </div>

            @if($this->lead->description)
                <div>
                    <h4 class="text-sm font-bold mb-2">Description & Notes</h4>
                    <div class="p-4 bg-base-200/40 rounded-xl text-xs text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $this->lead->description }}
                    </div>
                </div>
            @endif
        </x-card>

        <!-- Sidebar Attributes -->
        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Lead Metadata</h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Temperature</span>
                    <x-badge label="{{ $this->lead->temperature?->label() ?? 'Warm' }}" class="badge-{{ $this->lead->temperature?->color() ?? 'warning' }} mt-1" />
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Priority</span>
                    <x-badge label="{{ $this->lead->priority?->label() ?? 'Medium' }}" class="badge-outline mt-1" />
                </div>

                @if($this->lead->location)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Location</span>
                        <span class="font-medium text-base-content">{{ $this->lead->location }}</span>
                    </div>
                @endif

                @if($this->lead->source)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Lead Source</span>
                        <span class="font-medium text-base-content">{{ $this->lead->source }}</span>
                    </div>
                @endif

                @if($this->lead->product)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Linked Product / Equipment</span>
                        <span class="font-medium text-base-content">{{ $this->lead->product->name }}</span>
                    </div>
                @endif

                @if($this->lead->expected_close_date)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Expected Close Date</span>
                        <span class="font-medium text-base-content">{{ $this->lead->expected_close_date->format('M d, Y') }}</span>
                    </div>
                @endif
            </div>
        </x-card>
    </div>

    <!-- Edit Lead Modal -->
    <x-modal wire:model="editModal" title="Edit Lead Details" class="max-w-3xl">
        <div class="space-y-4">
            <x-input label="Lead Name / Title" wire:model="name" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Pipeline</label>
                    <select wire:model.live="pipeline_id" class="select select-bordered w-full text-sm">
                        @foreach($this->pipelinesList as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Stage</label>
                    <select wire:model="pipeline_stage_id" class="select select-bordered w-full text-sm">
                        @foreach($this->stagesList as $stg)
                            <option value="{{ $stg->id }}">{{ $stg->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Client Business</label>
                    <select wire:model="client_business_id" class="select select-bordered w-full text-sm">
                        <option value="">-- Select Client Business --</option>
                        @foreach($this->clientBusinessesList as $cb)
                            <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Assigned Sales User</label>
                    <select wire:model="assigned_user_id" class="select select-bordered w-full text-sm">
                        <option value="">-- Select User --</option>
                        @foreach($this->usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Estimated Value (₹)" type="number" step="0.01" wire:model="estimated_value" />
                <x-input label="Capacity / Size (kWp)" type="number" step="0.01" wire:model="size" />
                <x-input label="Location" wire:model="location" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Lead Source" wire:model="source" placeholder="e.g. Website, Referral, Cold Call" />
                <x-input label="Expected Close Date" type="date" wire:model="expected_close_date" />
            </div>

            <x-textarea label="Description & Notes" wire:model="description" rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('editModal', false)" />
            <x-button label="Update Lead" class="btn-primary" wire:click="updateLead" />
        </x-slot:actions>
    </x-modal>
</div>
