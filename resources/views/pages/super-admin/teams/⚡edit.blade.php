<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\Team;
use App\Models\TeamUser;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Edit Team')] class extends Component {
    use Toast;

    public Team $team;

    // Team General Info
    public string $name = '';
    public ?int $department_id = null;
    public string $description = '';

    // Add / Edit Member Modal
    public bool $memberModal = false;
    public ?int $editingTeamUserId = null;
    public ?int $memberUserId = null;
    public ?int $parentTeamUserId = null;
    public int $nodeOrder = 0;

    // Attach / Edit Project Modal
    public bool $projectModal = false;
    public ?int $selectedProjectId = null;
    public ?string $projectStartDate = null;
    public ?string $projectEndDate = null;

    public function mount(Team $team): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');

        $this->team = $team->load(['department', 'projects']);
        $this->name = $team->name;
        $this->department_id = $team->department_id;
        $this->description = $team->description ?? '';
    }

    public function saveTeam(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $teamSlug = Str::slug($this->name);
        $slugCheck = Team::where('slug', $teamSlug)->where('id', '!=', $this->team->id)->exists();
        if ($slugCheck) {
            $teamSlug = $teamSlug.'-'.rand(10, 99);
        }

        $this->team->update([
            'name' => $this->name,
            'slug' => $teamSlug,
            'department_id' => $this->department_id ?: null,
            'description' => $this->description ?: null,
        ]);

        $this->success('Team details saved successfully.');
    }

    public function openAddMemberModal(?int $parentTeamUserId = null): void
    {
        $this->resetMemberForm();
        $this->parentTeamUserId = $parentTeamUserId;
        $this->memberModal = true;
    }

    public function openEditMemberModal(int $teamUserId): void
    {
        $node = TeamUser::where('team_id', $this->team->id)->findOrFail($teamUserId);
        $this->editingTeamUserId = $node->id;
        $this->memberUserId = $node->user_id;
        $this->parentTeamUserId = $node->parent_team_user_id;
        $this->nodeOrder = $node->order;
        $this->memberModal = true;
    }

    public function saveTeamMember(): void
    {
        $uniqueRule = Rule::unique('team_user', 'user_id')->where('team_id', $this->team->id);
        if ($this->editingTeamUserId) {
            $uniqueRule->ignore($this->editingTeamUserId);
        }

        $this->validate([
            'memberUserId' => ['required', 'exists:users,id', $uniqueRule],
            'parentTeamUserId' => 'nullable|exists:team_user,id',
            'nodeOrder' => 'integer|min:0',
        ], [
            'memberUserId.unique' => 'This member is already added to this team. A member cannot be repeated in a single team.',
        ]);

        if ($this->editingTeamUserId && $this->editingTeamUserId === $this->parentTeamUserId) {
            $this->error('A team member node cannot report to itself.');
            return;
        }

        TeamUser::updateOrCreate(
            ['id' => $this->editingTeamUserId],
            [
                'team_id' => $this->team->id,
                'user_id' => $this->memberUserId,
                'parent_team_user_id' => $this->parentTeamUserId ?: null,
                'order' => $this->nodeOrder,
            ]
        );

        $this->memberModal = false;
        $this->success($this->editingTeamUserId ? 'Team member updated.' : 'Team member added to tree successfully.');
        $this->resetMemberForm();
    }

    public function removeTeamMember(int $teamUserId): void
    {
        $node = TeamUser::where('team_id', $this->team->id)->findOrFail($teamUserId);

        // Re-parent children nodes to this node's parent to maintain tree structure integrity
        TeamUser::where('parent_team_user_id', $node->id)->update([
            'parent_team_user_id' => $node->parent_team_user_id,
        ]);

        $node->delete();

        $this->success('Team member removed from tree.');
    }

    private function resetMemberForm(): void
    {
        $this->editingTeamUserId = null;
        $this->memberUserId = null;
        $this->parentTeamUserId = null;
        $this->nodeOrder = 0;
        $this->resetValidation();
    }

    // Attach Project Methods
    public function openAttachProjectModal(?int $projectId = null): void
    {
        $this->resetProjectForm();

        if ($projectId) {
            $project = $this->team->projects()->where('project_id', $projectId)->first();
            if ($project) {
                $this->selectedProjectId = $project->id;
                $this->projectStartDate = $project->pivot->start_date;
                $this->projectEndDate = $project->pivot->end_date;
            }
        }

        $this->projectModal = true;
    }

    public function attachProject(): void
    {
        $this->validate([
            'selectedProjectId' => 'required|exists:projects,id',
            'projectStartDate' => 'nullable|date',
            'projectEndDate' => 'nullable|date|after_or_equal:projectStartDate',
        ]);

        $this->team->projects()->syncWithoutDetaching([
            $this->selectedProjectId => [
                'start_date' => $this->projectStartDate ?: null,
                'end_date' => $this->projectEndDate ?: null,
            ],
        ]);

        $this->team->refresh()->load('projects');
        $this->projectModal = false;
        $this->success('Project attached to team successfully.');
        $this->resetProjectForm();
    }

    public function detachProject(int $projectId): void
    {
        $this->team->projects()->detach($projectId);
        $this->team->refresh()->load('projects');
        $this->success('Project detached from team.');
    }

    private function resetProjectForm(): void
    {
        $this->selectedProjectId = null;
        $this->projectStartDate = null;
        $this->projectEndDate = null;
        $this->resetValidation();
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function allProjects(): \Illuminate\Database\Eloquent\Collection
    {
        return Project::orderBy('name')->get();
    }

    #[Computed]
    public function rootNodes(): \Illuminate\Database\Eloquent\Collection
    {
        return TeamUser::query()
            ->with(['user', 'children.user', 'children.children.user'])
            ->where('team_id', $this->team->id)
            ->whereNull('parent_team_user_id')
            ->orderBy('order')
            ->get();
    }

    #[Computed]
    public function availableUsers(): \Illuminate\Database\Eloquent\Collection
    {
        $assignedUserIds = TeamUser::where('team_id', $this->team->id)
            ->when($this->editingTeamUserId, function ($q) {
                $currentNode = TeamUser::find($this->editingTeamUserId);
                if ($currentNode) {
                    $q->where('id', '!=', $currentNode->id);
                }
            })
            ->pluck('user_id');

        return User::whereNotIn('id', $assignedUserIds)->orderBy('name')->get();
    }

    #[Computed]
    public function parentMemberOptions(): array
    {
        return TeamUser::query()
            ->with('user')
            ->where('team_id', $this->team->id)
            ->when($this->editingTeamUserId, fn ($q) => $q->where('id', '!=', $this->editingTeamUserId))
            ->get()
            ->map(fn ($node) => [
                'id' => $node->id,
                'name' => $node->user?->name.($node->user?->email ? ' ('.$node->user->email.')' : ''),
            ])
            ->toArray();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Edit Team: {{ $this->team->name }}" subtitle="Manage team profile, attached projects, and tree reporting hierarchy." separator>
        <x-slot:actions>
            <x-button label="Back to Teams" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('teams.index')" wire:navigate />
            <x-button label="View Team" icon="o-eye" class="btn-outline btn-sm" :link="route('teams.show', $this->team->id)" wire:navigate />
            <x-button label="Save Changes" icon="o-check" class="btn-primary btn-sm" wire:click="saveTeam" />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar Column: General Info & Attached Projects -->
        <div class="space-y-6">
            <!-- Team Metadata Form -->
            <x-card title="General Information" subtitle="Update team name, department & description" class="border border-neutral-200 dark:border-neutral-700 space-y-4">
                <div class="space-y-4">
                    <x-input label="Team Name" wire:model="name" required />

                    <div>
                        <label class="block text-sm font-medium mb-1">Associated Department</label>
                        <select wire:model="department_id" class="select select-bordered w-full text-sm">
                            <option value="">-- Corporate Wide (No Department) --</option>
                            @foreach($this->departmentsList as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-textarea label="Description" wire:model="description" rows="3" />
                </div>

                <x-slot:actions>
                    <x-button label="Save General Info" class="btn-primary btn-sm" wire:click="saveTeam" icon="o-check" />
                </x-slot:actions>
            </x-card>

            <!-- Attached Projects Card -->
            <x-card title="Attached Projects" subtitle="Assign solar projects with start & end dates" class="border border-neutral-200 dark:border-neutral-700 space-y-4">
                <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-2">
                    <span class="text-xs font-bold text-gray-500 uppercase">Projects</span>
                    <x-button label="Attach Project" icon="o-plus" class="btn-primary btn-xs" wire:click="openAttachProjectModal(null)" />
                </div>

                <div class="space-y-2">
                    @forelse($this->team->projects as $project)
                        <div class="p-3 bg-base-200/50 rounded-xl border border-neutral-200 dark:border-neutral-700 text-xs space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-base-content">{{ $project->code }} - {{ $project->name }}</span>
                                <div class="flex items-center gap-1">
                                    <x-button icon="o-pencil" class="btn-ghost btn-xs" title="Edit Dates" wire:click="openAttachProjectModal({{ $project->id }})" />
                                    <x-button icon="o-trash" class="btn-ghost btn-xs text-error" title="Detach Project" wire:click="detachProject({{ $project->id }})" wire:confirm="Detach project {{ $project->name }} from this team?" />
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-1 text-[11px] text-gray-500">
                                <x-icon name="o-calendar" class="w-3.5 h-3.5" />
                                <span>
                                    @if($project->pivot->start_date)
                                        {{ \Carbon\Carbon::parse($project->pivot->start_date)->format('M d, Y') }}
                                    @else
                                        Start: N/A
                                    @endif
                                    &rarr;
                                    @if($project->pivot->end_date)
                                        {{ \Carbon\Carbon::parse($project->pivot->end_date)->format('M d, Y') }}
                                    @else
                                        Ongoing
                                    @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic py-2">No projects attached to this team.</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <!-- Tree Wise Team Members Manager -->
        <x-card title="Tree-Wise Team Members" subtitle="Add, update or remove hierarchy tree nodes. Each member can be added only once per team." class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-3">
                <span class="text-sm font-semibold text-gray-500">Hierarchy Reporting Tree</span>
                <x-button label="Add Member to Tree" icon="o-user-plus" class="btn-primary btn-xs" wire:click="openAddMemberModal(null)" />
            </div>

            <div class="space-y-4">
                @forelse($this->rootNodes as $index => $node)
                    <div class="p-4 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700">
                        @include('partials.team-tree-node', ['node' => $node, 'depth' => 0, 'readOnly' => false])
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-500 border-2 border-dashed border-neutral-300 dark:border-neutral-700 rounded-xl">
                        <x-icon name="o-user-group" class="w-10 h-10 mx-auto mb-2 text-gray-400" />
                        <p class="text-sm font-semibold">No team member tree nodes established</p>
                        <p class="text-xs text-gray-400 mt-1">Click "Add Member to Tree" to attach members hierarchically.</p>
                        <x-button label="Add Member to Tree" icon="o-user-plus" class="btn-primary btn-sm mt-3" wire:click="openAddMemberModal(null)" />
                    </div>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Add/Edit Member Modal -->
    <x-modal wire:model="memberModal" title="{{ $editingTeamUserId ? 'Edit Tree Member Node' : 'Add Member to Team Tree' }}">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select User <span class="text-error">*</span></label>
                <select wire:model="memberUserId" class="select select-bordered w-full text-sm" required>
                    <option value="">-- Select User --</option>
                    @foreach($this->availableUsers as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Note: Only users not already in this team are displayed.</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Reports To (Parent Team Node)</label>
                <select wire:model="parentTeamUserId" class="select select-bordered w-full text-sm">
                    <option value="">-- None (Root Node of Tree) --</option>
                    @foreach($this->parentMemberOptions as $opt)
                        <option value="{{ $opt['id'] }}">{{ $opt['name'] }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">If empty, this user becomes a root node in the team hierarchy.</p>
            </div>

            <x-input label="Display Sort Order" type="number" wire:model="nodeOrder" placeholder="0" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('memberModal', false)" />
            <x-button label="Save Member" class="btn-primary" wire:click="saveTeamMember" icon="o-check" />
        </x-slot:actions>
    </x-modal>

    <!-- Attach/Edit Project Modal -->
    <x-modal wire:model="projectModal" title="Attach Project to Team">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Select Project <span class="text-error">*</span></label>
                <select wire:model="selectedProjectId" class="select select-bordered w-full text-sm" required>
                    <option value="">-- Select Solar Project --</option>
                    @foreach($this->allProjects as $prj)
                        <option value="{{ $prj->id }}">{{ $prj->code }} - {{ $prj->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Assignment Start Date" type="date" wire:model="projectStartDate" />
                <x-input label="Assignment End Date" type="date" wire:model="projectEndDate" />
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('projectModal', false)" />
            <x-button label="Attach Project" class="btn-primary" wire:click="attachProject" icon="o-check" />
        </x-slot:actions>
    </x-modal>
</div>
