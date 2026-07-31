<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Edit Solar Project')] class extends Component {
    use Toast;

    public Project $project;

    public string $code = '';
    public string $name = '';
    public string $slug = '';
    public string $type = 'capex';
    public string $system_type = 'ground_mounted';
    public string $client_name = '';
    public string $location = '';
    public ?float $capacity_kwp = null;
    public ?float $budget = null;
    public ?float $contract_value = null;
    public string $status = 'planning';
    public ?string $start_date = null;
    public ?string $target_completion_date = null;
    public ?string $description = null;
    public ?int $department_id = null;
    public ?int $project_manager_id = null;

    public function mount(Project $project): void
    {
        $this->project = $project->load(['department', 'projectManager']);

        $this->code = $project->code;
        $this->name = $project->name;
        $this->slug = $project->slug;
        $this->type = $project->type;
        $this->system_type = $project->system_type;
        $this->client_name = $project->client_name;
        $this->location = $project->location;
        $this->capacity_kwp = (float) $project->capacity_kwp;
        $this->budget = (float) $project->budget;
        $this->contract_value = (float) $project->contract_value;
        $this->status = $project->status;
        $this->start_date = $project->start_date?->format('Y-m-d');
        $this->target_completion_date = $project->target_completion_date?->format('Y-m-d');
        $this->description = $project->description;
        $this->department_id = $project->department_id;
        $this->project_manager_id = $project->project_manager_id;
    }

    public function updatedName(): void
    {
        $this->slug = Str::slug($this->name);
    }

    public function saveProject(): void
    {
        $this->validate([
            'code' => 'required|string|max:50|unique:projects,code,'.$this->project->id,
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug,'.$this->project->id,
            'type' => 'required|in:'.implode(',', array_keys(Project::TYPES)),
            'system_type' => 'required|in:'.implode(',', array_keys(Project::SYSTEM_TYPES)),
            'client_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity_kwp' => 'required|numeric|min:0.1',
            'budget' => 'nullable|numeric|min:0',
            'contract_value' => 'nullable|numeric|min:0',
            'status' => 'required|in:'.implode(',', array_keys(Project::STATUSES)),
            'start_date' => 'nullable|date',
            'target_completion_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'project_manager_id' => 'nullable|exists:users,id',
        ]);

        $this->project->update([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'slug' => Str::slug($this->slug),
            'type' => $this->type,
            'system_type' => $this->system_type,
            'client_name' => $this->client_name,
            'location' => $this->location,
            'capacity_kwp' => $this->capacity_kwp,
            'budget' => $this->budget ?? 0,
            'contract_value' => $this->contract_value ?? 0,
            'status' => $this->status,
            'start_date' => $this->start_date ?: null,
            'target_completion_date' => $this->target_completion_date ?: null,
            'description' => $this->description ?: null,
            'department_id' => $this->department_id ?: null,
            'project_manager_id' => $this->project_manager_id ?: null,
        ]);

        $this->project->refresh();
        $this->success('Solar project updated successfully.');
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function usersList(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }

    #[Computed]
    public function projectTypesOptions(): array
    {
        return array_map(fn ($k, $v) => ['id' => $k, 'name' => $v], array_keys(Project::TYPES), Project::TYPES);
    }

    #[Computed]
    public function systemTypesOptions(): array
    {
        return array_map(fn ($k, $v) => ['id' => $k, 'name' => $v], array_keys(Project::SYSTEM_TYPES), Project::SYSTEM_TYPES);
    }

    #[Computed]
    public function statusOptions(): array
    {
        return array_map(fn ($k, $v) => ['id' => $k, 'name' => $v], array_keys(Project::STATUSES), Project::STATUSES);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Edit Project — {{ $this->project->code }}" subtitle="Update details for {{ $this->project->name }}" separator>
        <x-slot:actions>
            <x-button label="Back to Projects" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('projects.index')" wire:navigate />
            <x-button label="View Project" icon="o-eye" class="btn-outline btn-info btn-sm" :link="route('projects.show', $this->project->id)" wire:navigate />
        </x-slot:actions>
    </x-header>

    {{-- Project Summary Bar --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Code</span>
            <span class="text-xs font-mono font-bold text-primary">{{ $this->project->code }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Type</span>
            <span class="text-xs font-bold text-info">{{ $this->project->type_label }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Capacity</span>
            <span class="text-base font-extrabold text-amber-600 dark:text-amber-400">{{ $this->project->formatted_capacity }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Status</span>
            <span class="text-sm font-bold capitalize
                @if($this->project->status === 'completed') text-emerald-600
                @elseif($this->project->status === 'in_progress') text-blue-600
                @elseif($this->project->status === 'planning') text-amber-600
                @else text-gray-500 @endif">
                {{ $this->project->status_label }}
            </span>
        </x-card>
    </div>

    {{-- Edit Form --}}
    <x-card title="Project Details" subtitle="Edit all project fields below." class="border border-neutral-200 dark:border-neutral-700">
        <x-form wire:submit="saveProject">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Project Code" wire:model="code" placeholder="e.g. PRJ-CAP-2026-001" hint="Unique identifier" />
                <x-select label="Project Type" wire:model.live="type" :options="$this->projectTypesOptions" />
                <x-select label="System Type" wire:model="system_type" :options="$this->systemTypesOptions" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Project Title / Name" wire:model.live="name" placeholder="e.g. 5MW Ground Mounted Solar Park" />
                <x-input label="URL Slug" wire:model="slug" placeholder="e.g. 5mw-ground-mounted-solar-park" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Client / Customer Name" wire:model="client_name" placeholder="e.g. Tata Power Solar / Green Corp" />
                <x-input label="Location / City & State" wire:model="location" placeholder="e.g. Charanka, Gujarat" />
                <x-input label="Capacity (in kWp)" type="number" step="0.01" wire:model="capacity_kwp" placeholder="e.g. 5000 (for 5MWp)" hint="1000 kWp = 1 MWp" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Estimated Budget (₹)" type="number" step="0.01" wire:model="budget" placeholder="e.g. 250000000" />
                <x-input label="Contract Value (₹)" type="number" step="0.01" wire:model="contract_value" placeholder="e.g. 280000000" />
                <x-select label="Status" wire:model="status" :options="$this->statusOptions" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Start Date" type="date" wire:model="start_date" />
                <x-input label="Target Completion / COD Date" type="date" wire:model="target_completion_date" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-select label="Assigned Department" wire:model="department_id" :options="$this->departmentsList" placeholder="-- Select Department --" />
                <x-select label="Project Manager / Lead" wire:model="project_manager_id" :options="$this->usersList" placeholder="-- Select Manager --" />
            </div>

            <x-textarea label="Project Scope & Details" wire:model="description" placeholder="Technical specifications, contract scope notes, inverter/panel details..." rows="3" />

            <x-slot:actions>
                <x-button label="Save Changes" class="btn-primary" type="submit" icon="o-check" spinner="saveProject" />
            </x-slot:actions>
        </x-form>
    </x-card>
</div>
