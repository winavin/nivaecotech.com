<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Solar Project Overview & Attached Teams')] class extends Component {
    use Toast;

    public Project $project;

    // Project Edit Modal State
    public bool $editProjectModal = false;
    public string $name = '';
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

    // Attach Team Modal State
    public bool $attachTeamModal = false;
    public ?int $selectedTeamId = null;
    public ?string $teamStartDate = null;
    public ?string $teamEndDate = null;

    public function mount(Project $project): void
    {
        $this->project = $project->load(['department', 'projectManager', 'teams.rootNodes.user']);
    }

    public function openEditProjectModal(): void
    {
        $this->name = $this->project->name;
        $this->client_name = $this->project->client_name;
        $this->location = $this->project->location;
        $this->capacity_kwp = (float) $this->project->capacity_kwp;
        $this->budget = (float) $this->project->budget;
        $this->contract_value = (float) $this->project->contract_value;
        $this->status = $this->project->status;
        $this->start_date = $this->project->start_date?->format('Y-m-d');
        $this->target_completion_date = $this->project->target_completion_date?->format('Y-m-d');
        $this->description = $this->project->description;
        $this->department_id = $this->project->department_id;
        $this->project_manager_id = $this->project->project_manager_id;

        $this->editProjectModal = true;
    }

    public function saveProjectDetails(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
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
            'name' => $this->name,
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
        $this->editProjectModal = false;
        $this->success('Project details updated successfully.');
    }

    public function deleteProject(): void
    {
        $name = $this->project->name;
        $this->project->delete();
        $this->success("Project '{$name}' deleted successfully.");
        $this->redirect(route('projects.index'), navigate: true);
    }

    // Attach Team Management
    public function openAttachTeamModal(): void
    {
        $this->selectedTeamId = null;
        $this->teamStartDate = now()->format('Y-m-d');
        $this->teamEndDate = null;
        $this->attachTeamModal = true;
    }

    public function attachTeam(): void
    {
        $this->validate([
            'selectedTeamId' => 'required|exists:teams,id',
            'teamStartDate' => 'nullable|date',
            'teamEndDate' => 'nullable|date|after_or_equal:teamStartDate',
        ]);

        $this->project->teams()->syncWithoutDetaching([
            $this->selectedTeamId => [
                'start_date' => $this->teamStartDate ?: null,
                'end_date' => $this->teamEndDate ?: null,
            ],
        ]);

        $this->project->load('teams.rootNodes.user');
        $this->attachTeamModal = false;
        $this->success('Team attached to project with date range successfully.');
    }

    public function detachTeam(int $teamId): void
    {
        $this->project->teams()->detach($teamId);
        $this->project->load('teams.rootNodes.user');
        $this->success('Team detached from project.');
    }

    #[Computed]
    public function availableTeams(): \Illuminate\Database\Eloquent\Collection
    {
        $attachedTeamIds = $this->project->teams->pluck('id');

        return Team::whereNotIn('id', $attachedTeamIds)->orderBy('name')->get();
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
    <x-header title="{{ $this->project->name }}" subtitle="Code: {{ $this->project->code }} · Client: {{ $this->project->client_name }}" separator>
        <x-slot:actions>
            <x-button label="Back to Projects" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('projects.index')" wire:navigate />
            <x-button label="Edit Project Details" icon="o-pencil" class="btn-outline btn-primary btn-sm" wire:click="openEditProjectModal" />
            <x-button label="Attach Business Team" icon="o-user-group" class="btn-primary btn-sm" wire:click="openAttachTeamModal" />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteProject" wire:confirm="Are you sure you want to delete project '{{ $this->project->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <!-- Top Project Metrics Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Code & Type</span>
            <span class="text-xs font-mono font-bold text-primary">{{ $this->project->code }}</span>
            <span class="block text-[11px] font-semibold uppercase text-info mt-0.5">{{ $this->project->type_label }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Capacity</span>
            <span class="text-base font-extrabold text-amber-600 dark:text-amber-400">{{ $this->project->formatted_capacity }}</span>
            <span class="block text-[11px] text-gray-400 truncate">{{ $this->project->system_type_label }}</span>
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

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Contract Value</span>
            <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">₹{{ number_format($this->project->contract_value, 2) }}</span>
            <span class="block text-[11px] text-gray-400">Budget: ₹{{ number_format($this->project->budget, 2) }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Location</span>
            <span class="text-xs font-semibold text-base-content truncate block" title="{{ $this->project->location }}">{{ $this->project->location }}</span>
        </x-card>

        <x-card class="bg-base-100 border border-neutral-200 dark:border-neutral-700 shadow-sm p-3">
            <span class="text-[10px] font-semibold text-gray-400 uppercase block">Project Manager</span>
            <span class="text-xs font-semibold text-base-content truncate block">{{ $this->project->projectManager?->name ?? 'Unassigned' }}</span>
        </x-card>
    </div>

    @if($this->project->description)
        <x-card class="bg-neutral-50 dark:bg-zinc-800/50 border border-neutral-200 dark:border-neutral-700 shadow-sm text-xs">
            <h4 class="font-bold text-gray-500 uppercase text-[10px] mb-1">Project Scope & Notes</h4>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $this->project->description }}</p>
        </x-card>
    @endif

    <!-- Attached Business Teams Section -->
    <x-card title="Attached Business Teams" subtitle="Teams assigned to execute this project with start and end date ranges." class="border border-neutral-200 dark:border-neutral-700">
        <div class="space-y-6">
            @forelse($this->project->teams as $team)
                <div class="p-5 rounded-2xl bg-neutral-50 dark:bg-neutral-800/50 border border-neutral-200 dark:border-neutral-700 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-neutral-200 dark:border-neutral-700">
                        <div>
                            <h3 class="text-lg font-bold flex items-center gap-2">
                                👥 {{ $team->name }}
                                <span class="badge badge-primary badge-xs">{{ $team->rootNodes->count() }} Trees</span>
                            </h3>
                            <div class="text-xs text-gray-500 font-mono mt-0.5">
                                📅 Active Range: 
                                <strong>{{ $team->pivot->start_date ? \Carbon\Carbon::parse($team->pivot->start_date)->format('M d, Y') : 'Start (Immediate)' }}</strong>
                                to 
                                <strong>{{ $team->pivot->end_date ? \Carbon\Carbon::parse($team->pivot->end_date)->format('M d, Y') : 'End (Ongoing)' }}</strong>
                            </div>
                        </div>
                        <button wire:click="detachTeam({{ $team->id }})" wire:confirm="Detach team '{{ $team->name }}' from this project?" class="btn btn-xs btn-outline btn-error">
                            Detach Team
                        </button>
                    </div>

                    <!-- Team Trees Display -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider">Team Member Reporting Trees</h4>

                        @forelse($team->rootNodes as $index => $rootNode)
                            <div class="p-3 rounded-xl bg-base-100 dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700">
                                <span class="text-[11px] font-bold text-primary block mb-2">🌲 Tree #{{ $index + 1 }}</span>
                                @include('partials.team-tree-node', ['node' => $rootNode, 'depth' => 0])
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic">No trees defined for this team yet.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-gray-500">
                    <x-icon name="o-user-group" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                    <p class="text-sm font-semibold">No teams attached to this project yet.</p>
                    <p class="text-xs text-gray-400 mt-1">Click "Attach Business Team" to assign a working team with start and end dates.</p>
                    <div class="mt-4">
                        <x-button label="Attach Team" icon="o-plus" class="btn-primary btn-sm" wire:click="openAttachTeamModal" />
                    </div>
                </div>
            @endforelse
        </div>
    </x-card>

    <!-- Edit Project Modal -->
    <x-modal wire:model="editProjectModal" title="Edit Solar Project Overview" class="max-w-4xl">
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Project Title / Name" wire:model="name" required />
                <x-input label="Client / Customer Name" wire:model="client_name" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Location / City & State" wire:model="location" required />
                <x-input label="Capacity (in kWp)" type="number" step="0.01" wire:model="capacity_kwp" required hint="1000 kWp = 1 MWp" />
                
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
                <x-input label="Estimated Budget (₹)" type="number" step="0.01" wire:model="budget" />
                <x-input label="Contract Value (₹)" type="number" step="0.01" wire:model="contract_value" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Start Date" type="date" wire:model="start_date" />
                <x-input label="Target Completion Date" type="date" wire:model="target_completion_date" />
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

            <x-textarea label="Project Scope & Specifications" wire:model="description" rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('editProjectModal', false)" />
            <x-button label="Save Changes" class="btn-primary" wire:click="saveProjectDetails" />
        </x-slot:actions>
    </x-modal>

    <!-- Attach Team Modal -->
    <x-modal wire:model="attachTeamModal" title="Attach Business Team to Project">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Team <span class="text-error">*</span></label>
                <select wire:model="selectedTeamId" class="select select-bordered w-full" required>
                    <option value="">-- Select Team --</option>
                    @foreach($this->availableTeams as $t)
                        <option value="{{ $t->id }}">👥 {{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Attachment Start Date" type="date" wire:model="teamStartDate" />
                <x-input label="Attachment End Date" type="date" wire:model="teamEndDate" />
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('attachTeamModal', false)" />
            <x-button label="Attach Team" class="btn-primary" wire:click="attachTeam" />
        </x-slot:actions>
    </x-modal>
</div>
