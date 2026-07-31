<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Solar Projects Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public string $typeFilter = '';
    public string $statusFilter = '';
    public string $systemTypeFilter = '';

    // Project Form State
    public bool $createModal = false;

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

    // Delete state
    public ?Project $viewProject = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSystemTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedName(): void
    {
        $this->slug = Str::slug($this->name);
    }

    public function updatedType(): void
    {
        if (empty($this->code)) {
            $this->generateProjectCode();
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->generateProjectCode();
        $this->createModal = true;
    }



    public function createProject(): void
    {
        $this->slug = Str::slug($this->name);

        $this->validate([
            'code' => 'required|string|max:50|unique:projects,code',
            'name' => 'required|string|max:255',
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

        Project::create([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'slug' => $this->slug,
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

        $this->createModal = false;
        $this->resetForm();
        $this->success('Solar project created successfully.');
    }

    public function deleteProject(int $projectId): void
    {
        $project = Project::findOrFail($projectId);
        $projectName = $project->name;
        $project->delete();

        $this->success("Project '{$projectName}' deleted successfully.");
    }

    private function generateProjectCode(): void
    {
        $prefix = match ($this->type) {
            'capex' => 'PRJ-CAP-',
            'opex' => 'PRJ-OPX-',
            'maintenance' => 'PRJ-MNT-',
            default => 'PRJ-SOL-',
        };

        $year = date('Y');
        $random = rand(100, 999);
        $this->code = "{$prefix}{$year}-{$random}";
    }

    private function resetForm(): void
    {
        $this->code = '';
        $this->name = '';
        $this->slug = '';
        $this->type = 'capex';
        $this->system_type = 'ground_mounted';
        $this->client_name = '';
        $this->location = '';
        $this->capacity_kwp = null;
        $this->budget = null;
        $this->contract_value = null;
        $this->status = 'planning';
        $this->start_date = null;
        $this->target_completion_date = null;
        $this->description = null;
        $this->department_id = null;
        $this->project_manager_id = null;
        $this->resetValidation();
    }

    #[Computed]
    public function kpis(): array
    {
        $totalProjects = Project::count();
        $totalCapacityKwp = Project::sum('capacity_kwp');

        $capexCount = Project::where('type', 'capex')->count();
        $capexKwp = Project::where('type', 'capex')->sum('capacity_kwp');

        $opexCount = Project::where('type', 'opex')->count();
        $opexKwp = Project::where('type', 'opex')->sum('capacity_kwp');

        $maintenanceCount = Project::where('type', 'maintenance')->count();
        $maintenanceKwp = Project::where('type', 'maintenance')->sum('capacity_kwp');

        return [
            'total_projects' => $totalProjects,
            'total_capacity' => $totalCapacityKwp >= 1000 ? number_format($totalCapacityKwp / 1000, 2) . ' MWp' : number_format($totalCapacityKwp, 0) . ' kWp',
            'capex_count' => $capexCount,
            'capex_capacity' => $capexKwp >= 1000 ? number_format($capexKwp / 1000, 2) . ' MWp' : number_format($capexKwp, 0) . ' kWp',
            'opex_count' => $opexCount,
            'opex_capacity' => $opexKwp >= 1000 ? number_format($opexKwp / 1000, 2) . ' MWp' : number_format($opexKwp, 0) . ' kWp',
            'maintenance_count' => $maintenanceCount,
            'maintenance_capacity' => $maintenanceKwp >= 1000 ? number_format($maintenanceKwp / 1000, 2) . ' MWp' : number_format($maintenanceKwp, 0) . ' kWp',
        ];
    }

    #[Computed]
    public function projects()
    {
        return Project::query()
            ->with(['department', 'projectManager'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('code', 'like', '%'.$this->search.'%')
                        ->orWhere('client_name', 'like', '%'.$this->search.'%')
                        ->orWhere('location', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->typeFilter, fn ($query) => $query->where('type', $this->typeFilter))
            ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
            ->when($this->systemTypeFilter, fn ($query) => $query->where('system_type', $this->systemTypeFilter))
            ->latest()
            ->paginate(9);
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
}; ?>

<div class="w-full space-y-6">
    <x-header title="Solar Projects Management" subtitle="Manage Capital Expenditure, Operational Expenditure, and Operations & Maintenance projects for solar energy assets." separator>
        <x-slot:actions>
            <x-button label="New Project" icon="o-plus" class="btn-primary" wire:click="openCreateModal" />
        </x-slot:actions>
    </x-header>

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-amber-500/10 text-amber-600 rounded-xl">
                    <x-icon name="o-bolt" class="w-6 h-6" />
                </div>
                <div>
                    <span class="text-xs text-gray-500 font-medium">Total Capacity</span>
                    <h4 class="text-xl font-extrabold text-base-content">{{ $this->kpis['total_capacity'] }}</h4>
                    <span class="text-[11px] text-gray-400">{{ $this->kpis['total_projects'] }} total projects</span>
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-blue-500/10 text-blue-600 rounded-xl">
                    <x-icon name="o-building-office-2" class="w-6 h-6" />
                </div>
                <div>
                    <span class="text-xs text-gray-500 font-medium">Capital Expenditure Projects</span>
                    <h4 class="text-xl font-extrabold text-blue-600">{{ $this->kpis['capex_count'] }}</h4>
                    <span class="text-[11px] text-gray-400">{{ $this->kpis['capex_capacity'] }} capacity</span>
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-emerald-500/10 text-emerald-600 rounded-xl">
                    <x-icon name="o-chart-bar" class="w-6 h-6" />
                </div>
                <div>
                    <span class="text-xs text-gray-500 font-medium">Operational Expenditure / Power Purchase Agreement</span>
                    <h4 class="text-xl font-extrabold text-emerald-600">{{ $this->kpis['opex_count'] }}</h4>
                    <span class="text-[11px] text-gray-400">{{ $this->kpis['opex_capacity'] }} capacity</span>
                </div>
            </div>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-purple-500/10 text-purple-600 rounded-xl">
                    <x-icon name="o-wrench-screwdriver" class="w-6 h-6" />
                </div>
                <div>
                    <span class="text-xs text-gray-500 font-medium">Operations & Maintenance Contracts</span>
                    <h4 class="text-xl font-extrabold text-purple-600">{{ $this->kpis['maintenance_count'] }}</h4>
                    <span class="text-[11px] text-gray-400">{{ $this->kpis['maintenance_capacity'] }} under contract</span>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Search & Filter Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <x-input icon="o-magnifying-glass" placeholder="Search by name, code, client..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>

            <div>
                <select wire:model.live="typeFilter" class="select select-bordered w-full text-sm">
                    <option value="">All Project Types</option>
                    @foreach(App\Models\Project::TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="statusFilter" class="select select-bordered w-full text-sm">
                    <option value="">All Statuses</option>
                    @foreach(App\Models\Project::STATUSES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select wire:model.live="systemTypeFilter" class="select select-bordered w-full text-sm">
                    <option value="">All System Types</option>
                    @foreach(App\Models\Project::SYSTEM_TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-card>

    <!-- Projects Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Code</th>
                        <th>Project Name & Client</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>System Type</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Manager & Dept</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->projects as $project)
                        <tr onclick="Livewire.navigate('{{ route('projects.show', $project->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td class="font-mono font-bold text-primary">
                                {{ $project->code }}
                            </td>
                            <td>
                                <div>
                                    <a href="{{ route('projects.show', $project->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                        {{ $project->name }}
                                    </a>
                                    <span class="text-gray-400 block">{{ $project->client_name }}</span>
                                </div>
                            </td>
                            <td>
                                @if($project->type === 'capex')
                                    <span class="badge badge-info badge-sm font-semibold">Capital Expenditure</span>
                                @elseif($project->type === 'opex')
                                    <span class="badge badge-success badge-sm font-semibold">Operational Expenditure</span>
                                @else
                                    <span class="badge badge-warning badge-sm font-semibold">Operations & Maintenance</span>
                                @endif
                            </td>
                            <td class="font-extrabold text-amber-600 dark:text-amber-400">
                                {{ $project->formatted_capacity }}
                            </td>
                            <td>
                                {{ $project->system_type_label }}
                            </td>
                            <td class="truncate max-w-xs">
                                {{ $project->location }}
                            </td>
                            <td>
                                <span class="badge badge-sm capitalize 
                                    @if($project->status === 'completed') badge-success 
                                    @elseif($project->status === 'in_progress') badge-info 
                                    @elseif($project->status === 'planning') badge-warning 
                                    @else badge-ghost @endif">
                                    {{ $project->status_label }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <span class="font-medium text-neutral-700 dark:text-neutral-300 block">{{ $project->projectManager?->name ?? 'Unassigned' }}</span>
                                    <span class="text-gray-400 block text-[11px]">{{ $project->department?->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-500">
                                <x-icon name="o-bolt" class="w-12 h-12 mx-auto mb-2 text-amber-400" />
                                <p class="text-lg font-semibold">No solar projects found</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($search || $typeFilter || $statusFilter || $systemTypeFilter)
                                        No projects match your current search or filter options.
                                    @else
                                        Get started by adding your first CAPEX, OPEX, or Maintenance solar project.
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
        {{ $this->projects->links() }}
    </div>

    <!-- Create Project Modal -->
    <x-modal wire:model="createModal" title="Create New Solar Project" class="max-w-4xl">
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Project Code" wire:model="code" placeholder="e.g. PRJ-CAP-2026-001" required hint="Unique identifier" />
                
                <div>
                    <label class="block text-sm font-medium mb-1">Project Type <span class="text-error">*</span></label>
                    <select wire:model.live="type" class="select select-bordered w-full" required>
                        @foreach(App\Models\Project::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">System Type <span class="text-error">*</span></label>
                    <select wire:model="system_type" class="select select-bordered w-full" required>
                        @foreach(App\Models\Project::SYSTEM_TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <x-input label="Project Title / Name" wire:model.live="name" placeholder="e.g. 5MW Ground Mounted Solar Park" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Client / Customer Name" wire:model="client_name" placeholder="e.g. Tata Power Solar / Green Corp" required />
                <x-input label="Location / City & State" wire:model="location" placeholder="e.g. Charanka, Gujarat" required />
                <x-input label="Capacity (in kWp)" type="number" step="0.01" wire:model="capacity_kwp" placeholder="e.g. 5000 (for 5MWp)" required hint="1000 kWp = 1 MWp" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Estimated Budget (₹)" type="number" step="0.01" wire:model="budget" placeholder="e.g. 250000000" />
                <x-input label="Contract Value (₹)" type="number" step="0.01" wire:model="contract_value" placeholder="e.g. 280000000" />
                
                <div>
                    <label class="block text-sm font-medium mb-1">Status <span class="text-error">*</span></label>
                    <select wire:model="status" class="select select-bordered w-full" required>
                        @foreach(App\Models\Project::STATUSES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Start Date" type="date" wire:model="start_date" />
                <x-input label="Target Completion / COD Date" type="date" wire:model="target_completion_date" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Assigned Department</label>
                    <select wire:model="department_id" class="select select-bordered w-full">
                        <option value="">-- Select Department --</option>
                        @foreach($this->departmentsList as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Project Manager / Lead</label>
                    <select wire:model="project_manager_id" class="select select-bordered w-full">
                        <option value="">-- Select Manager --</option>
                        @foreach($this->usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-textarea label="Project Scope & Details" wire:model="description" placeholder="Technical specifications, contract scope notes, inverter/panel details..." rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('createModal', false)" />
            <x-button label="Create Project" class="btn-primary" wire:click="createProject" />
        </x-slot:actions>
    </x-modal>
</div>


