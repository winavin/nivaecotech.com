<?php

use App\Enums\LeadPriority;
use App\Enums\LeadTemperature;
use App\Models\ClientBusiness;
use App\Models\ClientContact;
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

new #[Title('Create New Lead')] class extends Component {
    use Toast;

    public int $currentStep = 1;

    public int $maxStepReached = 1;

    // Step 1: Client, Contact, Project & Product
    public ?int $client_business_id = null;

    public array $client_contact_ids = [];

    public ?int $project_id = null;

    public ?int $product_id = null;

    // Step 2: Representative
    public ?int $assigned_user_id = null;

    // Step 3: Pipeline & Stage
    public ?int $pipeline_id = null;

    public ?int $pipeline_stage_id = null;

    // Step 4: Financials & Capacity
    public string $temperature = 'warm';

    public string $priority = 'medium';

    public ?float $estimated_value = null;

    public ?float $size = null;

    public string $location = '';

    // Step 5: Source & Timeline
    public string $source = '';

    public ?string $expected_close_date = null;

    // Step 6: Lead Name
    public string $name = '';

    public bool $is_name_customized = false;

    // Step 7: Summary & Notes
    public string $description = '';

    // Inline Modals State
    public bool $showNewClientModal = false;

    public string $newClientName = '';

    public string $newClientEmail = '';

    public string $newClientPhone = '';

    public string $newClientWebsite = '';

    public string $newClientAddress = '';

    public bool $showNewContactModal = false;

    public string $newContactName = '';

    public string $newContactEmail = '';

    public string $newContactPhone = '';

    public string $newContactJobTitle = '';

    public function mount(
        ?int $pipeline_id = null,
        ?int $stage_id = null,
        ?int $client_business_id = null,
        ?int $project_id = null
    ): void {
        $pipeline_id = $pipeline_id ?? request()->query('pipeline_id');
        $stage_id = $stage_id ?? request()->query('stage_id');
        $client_business_id = $client_business_id ?? request()->query('client_business_id');
        $project_id = $project_id ?? request()->query('project_id');

        if ($pipeline_id) {
            $this->pipeline_id = (int) $pipeline_id;
        }

        if ($stage_id) {
            $this->pipeline_stage_id = (int) $stage_id;
        }

        if ($client_business_id) {
            $this->client_business_id = (int) $client_business_id;
        }

        if ($project_id) {
            $this->project_id = (int) $project_id;
        }

        if (! $this->pipeline_id) {
            $defaultPipeline = Pipeline::where('is_default', true)->first() ?? Pipeline::first();
            if ($defaultPipeline) {
                $this->pipeline_id = $defaultPipeline->id;
            }
        }

        if (! $this->pipeline_stage_id && $this->pipeline_id) {
            $pipeline = Pipeline::with('stages')->find($this->pipeline_id);
            $this->pipeline_stage_id = $pipeline?->stages->first()?->id;
        }

        $this->assigned_user_id = auth()->id();
    }

    public function updatedClientBusinessId(): void
    {
        $this->client_contact_ids = [];
        if (! $this->is_name_customized) {
            $this->applySuggestedName();
        }
    }

    public function updatedProductId(): void
    {
        if (! $this->is_name_customized) {
            $this->applySuggestedName();
        }
    }

    public function updatedProjectId(): void
    {
        if (! $this->is_name_customized) {
            $this->applySuggestedName();
        }
    }

    public function updatedSize(): void
    {
        if (! $this->is_name_customized) {
            $this->applySuggestedName();
        }
    }

    public function updatedPipelineId(?int $val): void
    {
        if ($val) {
            $p = Pipeline::with('stages')->find($val);
            $this->pipeline_stage_id = $p?->stages->first()?->id;
        } else {
            $this->pipeline_stage_id = null;
        }
    }

    public function updatedName(): void
    {
        $this->is_name_customized = true;
    }

    public function generateSuggestedName(): string
    {
        $parts = [];

        if ($this->client_business_id) {
            $client = ClientBusiness::find($this->client_business_id);
            if ($client) {
                $parts[] = $client->name;
            }
        } elseif ($this->project_id) {
            $project = Project::find($this->project_id);
            if ($project) {
                $parts[] = $project->name;
            }
        }

        if ($this->product_id) {
            $product = Product::find($this->product_id);
            if ($product) {
                $parts[] = $product->name;
            }
        }

        if ($this->size) {
            $parts[] = $this->size.' kWp';
        }

        if (empty($parts)) {
            return 'Solar Deal Opportunity - '.now()->format('M Y');
        }

        return implode(' - ', $parts);
    }

    public function applySuggestedName(): void
    {
        $this->name = $this->generateSuggestedName();
        $this->is_name_customized = false;
    }

    public function saveNewClientBusiness(): void
    {
        $this->validate([
            'newClientName' => 'required|string|max:255',
            'newClientEmail' => 'nullable|email|max:255',
            'newClientPhone' => 'nullable|string|max:255',
            'newClientWebsite' => 'nullable|string|max:255',
            'newClientAddress' => 'nullable|string|max:500',
        ]);

        $client = ClientBusiness::create([
            'name' => $this->newClientName,
            'email' => $this->newClientEmail ?: null,
            'phone' => $this->newClientPhone ?: null,
            'website' => $this->newClientWebsite ?: null,
            'address' => $this->newClientAddress ?: null,
            'owner_id' => auth()->id(),
        ]);

        $this->client_business_id = $client->id;
        $this->client_contact_ids = [];
        $this->resetNewClientForm();
        $this->showNewClientModal = false;
        $this->success("Client '{$client->name}' created successfully.");

        if (! $this->is_name_customized) {
            $this->applySuggestedName();
        }
    }

    protected function resetNewClientForm(): void
    {
        $this->newClientName = '';
        $this->newClientEmail = '';
        $this->newClientPhone = '';
        $this->newClientWebsite = '';
        $this->newClientAddress = '';
    }

    public function saveNewClientContact(): void
    {
        if (! $this->client_business_id) {
            $this->error('Please select or create a Client Business first.');

            return;
        }

        $this->validate([
            'newContactName' => 'required|string|max:255',
            'newContactEmail' => 'nullable|email|max:255',
            'newContactPhone' => 'nullable|string|max:255',
            'newContactJobTitle' => 'nullable|string|max:255',
        ]);

        $contact = ClientContact::create([
            'client_business_id' => $this->client_business_id,
            'name' => $this->newContactName,
            'email' => $this->newContactEmail ?: null,
            'phone' => $this->newContactPhone ?: null,
            'job_title' => $this->newContactJobTitle ?: null,
        ]);

        $this->client_contact_ids[] = (string) $contact->id;
        $this->resetNewContactForm();
        $this->showNewContactModal = false;
        $this->success("Contact '{$contact->name}' created successfully.");
    }

    protected function resetNewContactForm(): void
    {
        $this->newContactName = '';
        $this->newContactEmail = '';
        $this->newContactPhone = '';
        $this->newContactJobTitle = '';
    }

    public function validateCurrentStep(): bool
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'client_business_id' => 'nullable|exists:client_businesses,id',
                'client_contact_ids' => 'nullable|array',
                'client_contact_ids.*' => 'exists:client_contacts,id',
                'project_id' => 'nullable|exists:projects,id',
                'product_id' => 'nullable|exists:products,id',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'assigned_user_id' => 'required|exists:users,id',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'pipeline_id' => 'required|exists:pipelines,id',
                'pipeline_stage_id' => 'required|exists:pipeline_stages,id',
            ]);
        } elseif ($this->currentStep === 4) {
            $this->validate([
                'temperature' => 'required|string',
                'priority' => 'required|string',
                'estimated_value' => 'nullable|numeric|min:0',
                'size' => 'nullable|numeric|min:0',
                'location' => 'nullable|string|max:255',
            ]);
        } elseif ($this->currentStep === 5) {
            $this->validate([
                'source' => 'nullable|string|max:255',
                'expected_close_date' => 'nullable|date',
            ]);
        } elseif ($this->currentStep === 6) {
            $this->validate([
                'name' => 'required|string|max:255',
            ]);
        }

        return true;
    }

    public function nextStep(): void
    {
        if ($this->validateCurrentStep()) {
            if ($this->currentStep < 7) {
                $this->currentStep++;
                $this->maxStepReached = max($this->maxStepReached, $this->currentStep);

                if ($this->currentStep === 6 && (empty($this->name) || ! $this->is_name_customized)) {
                    $this->applySuggestedName();
                }
            }
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step <= $this->maxStepReached) {
            $this->currentStep = $step;
            if ($step === 6 && (empty($this->name) || ! $this->is_name_customized)) {
                $this->applySuggestedName();
            }
        }
    }

    public function saveLead(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'pipeline_id' => 'required|exists:pipelines,id',
            'pipeline_stage_id' => 'required|exists:pipeline_stages,id',
            'client_business_id' => 'nullable|exists:client_businesses,id',
            'client_contact_ids' => 'nullable|array',
            'client_contact_ids.*' => 'exists:client_contacts,id',
            'product_id' => 'nullable|exists:products,id',
            'project_id' => 'nullable|exists:projects,id',
            'assigned_user_id' => 'required|exists:users,id',
            'temperature' => 'required|string',
            'priority' => 'required|string',
            'estimated_value' => 'nullable|numeric|min:0',
            'size' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $stage = PipelineStage::find($this->pipeline_stage_id);

        $extraData = [];
        $selectedContacts = ClientContact::whereIn('id', $this->client_contact_ids)->get();
        if ($selectedContacts->isNotEmpty()) {
            $extraData['client_contacts'] = $selectedContacts->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'email' => $c->email,
                'phone' => $c->phone,
                'job_title' => $c->job_title,
            ])->toArray();
        }

        $lead = Lead::create([
            'name' => $this->name,
            'pipeline_id' => $this->pipeline_id,
            'pipeline_stage_id' => $this->pipeline_stage_id,
            'client_business_id' => $this->client_business_id ?: null,
            'client_contact_id' => ! empty($this->client_contact_ids) ? (int) $this->client_contact_ids[0] : null,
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
            'won_at' => $stage?->is_won ? now() : null,
            'lost_at' => $stage?->is_lost ? now() : null,
            'extra' => ! empty($extraData) ? $extraData : null,
        ]);

        if (! empty($this->client_contact_ids)) {
            $lead->clientContacts()->sync($this->client_contact_ids);
        }

        $this->success("Lead '{$lead->name}' created successfully.");

        $this->redirectRoute('leads.show', ['lead' => $lead->id], navigate: true);
    }

    #[Computed]
    public function clientBusinessesList(): \Illuminate\Database\Eloquent\Collection
    {
        return ClientBusiness::orderBy('name')->get();
    }

    #[Computed]
    public function clientContactsList(): \Illuminate\Database\Eloquent\Collection
    {
        if (! $this->client_business_id) {
            return new \Illuminate\Database\Eloquent\Collection;
        }

        return ClientContact::where('client_business_id', $this->client_business_id)->orderBy('name')->get();
    }

    #[Computed]
    public function teamProjectsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Project::whereHas('teams')->orderBy('name')->get();
    }

    #[Computed]
    public function productsList()
    {
        $userId = $this->assigned_user_id ?: auth()->id();
        $user = $userId ? User::with('teams')->find($userId) : null;
        $userTeamIds = $user ? $user->teams->pluck('id')->toArray() : [];

        $associatedProductIds = ! empty($userTeamIds)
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
    public function usersList(): \Illuminate\Database\Eloquent\Collection
    {
        return User::with('teams')->orderBy('name')->get();
    }

    #[Computed]
    public function prioritiesList(): array
    {
        return array_map(fn ($case) => ['id' => $case->value, 'name' => $case->label()], LeadPriority::cases());
    }

    #[Computed]
    public function temperaturesList(): array
    {
        return array_map(fn ($case) => ['id' => $case->value, 'name' => $case->label()], LeadTemperature::cases());
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Create New Lead" subtitle="7-Step Guided Lead & Sales Opportunity Wizard." separator>
        <x-slot:actions>
            <x-button label="Back to Leads" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('leads.index')" wire:navigate />
            <x-button label="Kanban Board" icon="o-view-columns" class="btn-outline btn-primary btn-sm" :link="route('leads.kanban')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <!-- Wizard Steps Header -->
    <div class="w-full overflow-x-auto pb-2">
        <ul class="steps steps-horizontal w-full text-xs font-medium min-w-[700px]">
            <li class="step cursor-pointer {{ $currentStep >= 1 ? 'step-primary' : '' }}" wire:click="goToStep(1)">
                1. Client & Product
            </li>
            <li class="step {{ $currentStep >= 2 ? 'step-primary' : '' }} {{ $maxStepReached >= 2 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(2)">
                2. Representative
            </li>
            <li class="step {{ $currentStep >= 3 ? 'step-primary' : '' }} {{ $maxStepReached >= 3 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(3)">
                3. Pipeline & Stage
            </li>
            <li class="step {{ $currentStep >= 4 ? 'step-primary' : '' }} {{ $maxStepReached >= 4 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(4)">
                4. Deal Parameters
            </li>
            <li class="step {{ $currentStep >= 5 ? 'step-primary' : '' }} {{ $maxStepReached >= 5 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(5)">
                5. Source & Timeline
            </li>
            <li class="step {{ $currentStep >= 6 ? 'step-primary' : '' }} {{ $maxStepReached >= 6 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(6)">
                6. Lead Name
            </li>
            <li class="step {{ $currentStep >= 7 ? 'step-primary' : '' }} {{ $maxStepReached >= 7 ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}" wire:click="goToStep(7)">
                7. Summary & Submit
            </li>
        </ul>
    </div>

    <!-- Main Step Card -->
    <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm">
        
        <!-- Step 1: Client, Contact, Project & Product -->
        @if($currentStep === 1)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-user-group" class="w-5 h-5 text-primary" />
                            Step 1: Client, Contacts, Solar Project & Product
                        </h3>
                        <p class="text-xs text-neutral-500">Associate an existing or new client business, contact persons (multi-select), project, and product offering.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 1 of 7</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Client Business Selection -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-semibold">Client Business</label>
                            <button type="button" wire:click="$set('showNewClientModal', true)" class="text-xs text-primary hover:underline flex items-center gap-1 font-medium">
                                <x-icon name="o-plus-circle" class="w-3.5 h-3.5" />
                                + Create New Client
                            </button>
                        </div>
                        <x-select wire:model.live="client_business_id" :options="$this->clientBusinessesList" placeholder="-- Select Client Business --" />
                    </div>

                    <!-- Client Contacts Multi-Selection -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-semibold flex items-center gap-1">
                                Client Contacts
                                @if(count($client_contact_ids) > 0)
                                    <span class="badge badge-primary badge-sm">{{ count($client_contact_ids) }} selected</span>
                                @endif
                            </label>
                            @if($client_business_id)
                                <button type="button" wire:click="$set('showNewContactModal', true)" class="text-xs text-primary hover:underline flex items-center gap-1 font-medium">
                                    <x-icon name="o-plus-circle" class="w-3.5 h-3.5" />
                                    + Create New Contact
                                </button>
                            @endif
                        </div>

                        @if(!$client_business_id)
                            <div class="p-3 bg-base-200 rounded-lg text-xs text-neutral-500 italic">
                                Select a Client Business first to load contacts.
                            </div>
                        @elseif($this->clientContactsList->isEmpty())
                            <div class="p-3 bg-base-200 rounded-lg text-xs text-neutral-500 flex items-center justify-between">
                                <span>No contacts found for this client.</span>
                                <button type="button" wire:click="$set('showNewContactModal', true)" class="text-xs text-primary hover:underline font-medium">
                                    + Add Contact
                                </button>
                            </div>
                        @else
                            <div class="border border-neutral-200 dark:border-neutral-700 rounded-lg p-2.5 max-h-44 overflow-y-auto space-y-1 bg-base-100">
                                @foreach($this->clientContactsList as $contact)
                                    <label class="flex items-center gap-2 text-sm p-1.5 hover:bg-base-200 rounded cursor-pointer transition">
                                        <input type="checkbox" wire:model.live="client_contact_ids" value="{{ $contact->id }}" class="checkbox checkbox-primary checkbox-xs" />
                                        <div class="flex-1 min-w-0">
                                            <span class="font-medium text-xs text-base-content block truncate">{{ $contact->name }}</span>
                                            @if($contact->job_title || $contact->email || $contact->phone)
                                                <span class="text-[10px] text-neutral-400 block truncate">
                                                    {{ implode(' • ', array_filter([$contact->job_title, $contact->email, $contact->phone])) }}
                                                </span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Connected Solar Project (with Teams) -->
                    <div class="space-y-2">
                        <x-select label="Solar Project (Team Connected)" wire:model.live="project_id" :options="$this->teamProjectsList" placeholder="-- Connect to Existing Solar Project (Optional) --" hint="Shows existing projects attached to teams." />
                    </div>

                    <!-- Product Selection -->
                    <div class="space-y-2">
                        <x-select label="Product Offered" wire:model.live="product_id" :options="$this->productsList" placeholder="-- Select Product / System --" />
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 2: Representative Assignment -->
        @if($currentStep === 2)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-user" class="w-5 h-5 text-primary" />
                            Step 2: Assign Lead Representative
                        </h3>
                        <p class="text-xs text-neutral-500">Assign an account owner or team representative responsible for managing this lead.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 2 of 7</span>
                </div>

                <div class="max-w-xl space-y-4">
                    <div class="space-y-2">
                        <x-select label="Assigned Representative" wire:model="assigned_user_id" :options="$this->usersList" placeholder="-- Select Representative --" hint="Defaulted to your current login account. Select any team member if reassigning." />
                    </div>

                    @if($assigned_user_id)
                        @php
                            $selectedUser = $this->usersList->firstWhere('id', $assigned_user_id);
                        @endphp
                        @if($selectedUser)
                            <div class="p-4 bg-base-200 rounded-lg border border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-base">
                                    {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-semibold text-sm">{{ $selectedUser->name }}</h4>
                                    <p class="text-xs text-neutral-500">{{ $selectedUser->email }}</p>
                                    @if($selectedUser->teams->count() > 0)
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @foreach($selectedUser->teams as $tm)
                                                <span class="badge badge-ghost badge-xs">{{ $tm->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endif

        <!-- Step 3: Pipeline & Pipeline Stage -->
        @if($currentStep === 3)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-funnel" class="w-5 h-5 text-primary" />
                            Step 3: Select Pipeline & Stage
                        </h3>
                        <p class="text-xs text-neutral-500">Target sales pipeline and current opportunity status stage.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 3 of 7</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-select label="Target Pipeline" wire:model.live="pipeline_id" :options="$this->pipelinesList" placeholder="-- Select Pipeline --" />
                    <x-select label="Initial Stage" wire:model="pipeline_stage_id" :options="$this->formStagesList" placeholder="-- Select Stage --" />
                </div>
            </div>
        @endif

        <!-- Step 4: Deal Financials & Capacity -->
        @if($currentStep === 4)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-currency-rupee" class="w-5 h-5 text-primary" />
                            Step 4: Priority, Value, Capacity & Location
                        </h3>
                        <p class="text-xs text-neutral-500">Key technical and financial indicators for this lead.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 4 of 7</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-select label="Priority Level" wire:model="priority" :options="$this->prioritiesList" />
                    <x-select label="Lead Temperature" wire:model="temperature" :options="$this->temperaturesList" />

                    <x-input label="Estimated Deal Value (₹)" type="number" step="0.01" wire:model="estimated_value" placeholder="e.g. 2500000" />
                    <x-input label="System Capacity (kWp)" type="number" step="0.01" wire:model.live="size" placeholder="e.g. 500" />
                    <div class="md:col-span-2">
                        <x-input label="Project / Site Location" wire:model="location" placeholder="e.g. Sanand Industrial Estate, Gujarat" />
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 5: Source & Timeline -->
        @if($currentStep === 5)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-arrow-trending-up" class="w-5 h-5 text-primary" />
                            Step 5: Lead Source & Target Close Date
                        </h3>
                        <p class="text-xs text-neutral-500">Channel origin and anticipated timeline for deal closure.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 5 of 7</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input label="Lead Source" wire:model="source" placeholder="e.g. Inbound Website / Cold Call / Exhibition / Referral" />
                    <x-input label="Expected Close Date" type="date" wire:model="expected_close_date" />
                </div>
            </div>
        @endif

        <!-- Step 6: Suggested Lead Name -->
        @if($currentStep === 6)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-sparkles" class="w-5 h-5 text-primary" />
                            Step 6: Suggested Lead Name
                        </h3>
                        <p class="text-xs text-neutral-500">Review or adjust the suggested name generated from your entered parameters.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Step 6 of 7</span>
                </div>

                <div class="max-w-2xl space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-semibold">Lead Title / Name <span class="text-error">*</span></label>
                            <button type="button" wire:click="applySuggestedName" class="text-xs text-primary hover:underline flex items-center gap-1 font-medium">
                                <x-icon name="o-arrow-path" class="w-3.5 h-3.5" />
                                Re-generate Auto Suggestion
                            </button>
                        </div>
                        <x-input wire:model="name" placeholder="Enter custom lead name..." class="text-base font-semibold" />
                    </div>

                    <div class="p-4 bg-primary/5 rounded-lg border border-primary/20 text-xs space-y-1">
                        <div class="font-semibold text-primary flex items-center gap-1">
                            <x-icon name="o-light-bulb" class="w-4 h-4" /> Smart Naming Logic:
                        </div>
                        <p class="text-neutral-600 dark:text-neutral-300">
                            Auto-combines Client/Project Name + Product Type + System Capacity (kWp) for clear pipeline organization.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 7: Summary Review & Notes -->
        @if($currentStep === 7)
            <div class="space-y-6">
                <div class="border-b border-neutral-200 dark:border-neutral-700 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-base-content flex items-center gap-2">
                            <x-icon name="o-check-circle" class="w-5 h-5 text-primary" />
                            Step 7: Review Summary & Submit
                        </h3>
                        <p class="text-xs text-neutral-500">Confirm all details and add optional technical notes before creating the lead.</p>
                    </div>
                    <span class="badge badge-primary badge-outline text-xs">Final Step</span>
                </div>

                <!-- Summary Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Card 1: Deal Title & Pipeline -->
                    <div class="p-4 rounded-lg bg-base-200 border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <span class="text-xs uppercase tracking-wider text-neutral-400 font-bold">Deal Info & Pipeline</span>
                        <h4 class="font-bold text-base text-primary">{{ $name }}</h4>
                        <div class="text-xs space-y-1">
                            <div><span class="font-semibold">Pipeline:</span> {{ $this->pipelinesList->firstWhere('id', $pipeline_id)?->name ?? 'N/A' }}</div>
                            <div><span class="font-semibold">Stage:</span> {{ $this->formStagesList->firstWhere('id', $pipeline_stage_id)?->name ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Card 2: Client & Contacts -->
                    <div class="p-4 rounded-lg bg-base-200 border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <span class="text-xs uppercase tracking-wider text-neutral-400 font-bold">Client & Representative</span>
                        <div class="text-xs space-y-1.5">
                            <div><span class="font-semibold">Client:</span> {{ $this->clientBusinessesList->firstWhere('id', $client_business_id)?->name ?? 'Not Specified' }}</div>
                            <div>
                                <span class="font-semibold block mb-0.5">Contacts ({{ count($client_contact_ids) }}):</span>
                                @if(empty($client_contact_ids))
                                    <span class="text-neutral-400">None selected</span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($this->clientContactsList->whereIn('id', $client_contact_ids) as $selectedContact)
                                            <span class="badge badge-neutral badge-xs">{{ $selectedContact->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div><span class="font-semibold">Assigned To:</span> {{ $this->usersList->firstWhere('id', $assigned_user_id)?->name ?? 'Unassigned' }}</div>
                        </div>
                    </div>

                    <!-- Card 3: Specs & Financials -->
                    <div class="p-4 rounded-lg bg-base-200 border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <span class="text-xs uppercase tracking-wider text-neutral-400 font-bold">Technical & Financials</span>
                        <div class="text-xs space-y-1">
                            <div><span class="font-semibold">Value:</span> {{ $estimated_value ? '₹' . number_format($estimated_value, 2) : 'N/A' }}</div>
                            <div><span class="font-semibold">Capacity:</span> {{ $size ? $size . ' kWp' : 'N/A' }}</div>
                            <div><span class="font-semibold">Priority / Temp:</span> {{ ucfirst($priority) }} / {{ ucfirst($temperature) }}</div>
                            <div><span class="font-semibold">Location:</span> {{ $location ?: 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Notes / Description -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold">Initial Technical Notes & Requirements</label>
                    <x-textarea wire:model="description" placeholder="Add roof specifications, discom connection details, transformer notes..." rows="3" />
                </div>
            </div>
        @endif

        <!-- Wizard Navigation Footer -->
        <div class="flex items-center justify-between pt-6 border-t border-neutral-200 dark:border-neutral-700">
            <div>
                @if($currentStep > 1)
                    <x-button label="Previous" icon="o-chevron-left" wire:click="previousStep" class="btn-ghost btn-sm" />
                @endif
            </div>

            <div class="flex items-center gap-3">
                <x-button label="Cancel" class="btn-ghost btn-sm" :link="route('leads.index')" wire:navigate />
                
                @if($currentStep < 7)
                    <x-button label="Next Step" icon-right="o-chevron-right" wire:click="nextStep" class="btn-primary btn-sm" />
                @else
                    <x-button label="Submit & Create Lead" icon="o-check" wire:click="saveLead" class="btn-success text-white btn-sm" />
                @endif
            </div>
        </div>
    </x-card>

    <!-- Modal 1: Quick Create Client Business -->
    <x-modal wire:model="showNewClientModal" title="Create New Client Business" separator>
        <x-form wire:submit="saveNewClientBusiness">
            <x-input label="Business Name" wire:model="newClientName" placeholder="e.g. SunTech Solar Pvt Ltd" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Email" type="email" wire:model="newClientEmail" placeholder="contact@suntech.com" />
                <x-input label="Phone" wire:model="newClientPhone" placeholder="+91 98765 43210" />
            </div>
            <x-input label="Website" wire:model="newClientWebsite" placeholder="https://suntech.com" />
            <x-textarea label="Address" wire:model="newClientAddress" placeholder="Registered office address..." rows="2" />

            <x-slot:actions>
                <x-button label="Cancel" wire:click="$set('showNewClientModal', false)" class="btn-ghost" />
                <x-button label="Save Client" type="submit" icon="o-check" class="btn-primary" spinner="saveNewClientBusiness" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    <!-- Modal 2: Quick Create Client Contact -->
    <x-modal wire:model="showNewContactModal" title="Create New Client Contact" separator>
        <x-form wire:submit="saveNewClientContact">
            <x-input label="Contact Person Name" wire:model="newContactName" placeholder="e.g. Rajesh Sharma" />
            <x-input label="Job Title / Designation" wire:model="newContactJobTitle" placeholder="e.g. Managing Director / Vice President" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Email" type="email" wire:model="newContactEmail" placeholder="rajesh@suntech.com" />
                <x-input label="Phone" wire:model="newContactPhone" placeholder="+91 98765 12345" />
            </div>

            <x-slot:actions>
                <x-button label="Cancel" wire:click="$set('showNewContactModal', false)" class="btn-ghost" />
                <x-button label="Save Contact" type="submit" icon="o-check" class="btn-primary" spinner="saveNewClientContact" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
