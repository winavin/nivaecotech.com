<?php

use App\Models\Department;
use App\Models\Position;
use App\Models\Role;
use App\Models\Team;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Organization Hierarchy Tree View')] class extends Component {
    public string $viewMode = 'roles'; // roles, positions, or teams
    public ?int $departmentId = null;
    public ?int $teamId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Administrators can access tree view.');
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }

    #[Computed]
    public function teamsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Team::orderBy('name')->get();
    }

    #[Computed]
    public function rootRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::query()
            ->with(['department', 'users', 'children', 'parent'])
            ->when($this->departmentId, function ($query) {
                $query->where('department_id', $this->departmentId)
                    ->where(function ($q) {
                        $q->whereNull('parent_role_id')
                            ->orWhereDoesntHave('parent', function ($pq) {
                                $pq->where('department_id', $this->departmentId);
                            });
                    });
            }, function ($query) {
                $query->whereNull('parent_role_id');
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function rootPositions(): \Illuminate\Database\Eloquent\Collection
    {
        return Position::query()
            ->with(['department', 'role', 'users', 'children', 'parent'])
            ->when($this->departmentId, function ($query) {
                $query->where('department_id', $this->departmentId)
                    ->where(function ($q) {
                        $q->whereNull('parent_position_id')
                            ->orWhereDoesntHave('parent', function ($pq) {
                                $pq->where('department_id', $this->departmentId);
                            });
                    });
            }, function ($query) {
                $query->whereNull('parent_position_id');
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function activeTeam(): ?Team
    {
        if ($this->teamId) {
            return Team::find($this->teamId);
        }

        return $this->teamsList->first();
    }

    #[Computed]
    public function activeTeamRootNodes(): \Illuminate\Database\Eloquent\Collection
    {
        if (! $this->activeTeam) {
            return new \Illuminate\Database\Eloquent\Collection;
        }

        return $this->activeTeam->rootNodes()->with(['user', 'children', 'parent'])->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Organization & Team Hierarchy Trees" subtitle="Visualize Human Resource Role Hierarchy trees, Organization Position Seats, or Business Team Member trees." separator>
        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2">
                <x-button label="Role Wise" icon="o-shield-check" class="{{ $viewMode === 'roles' ? 'btn-primary' : 'btn-outline' }}" wire:click="$set('viewMode', 'roles')" />
                <x-button label="User Wise" icon="o-briefcase" class="{{ $viewMode === 'positions' ? 'btn-primary' : 'btn-outline' }}" wire:click="$set('viewMode', 'positions')" />
                <x-button label="Team wise" icon="o-user-group" class="{{ $viewMode === 'teams' ? 'btn-primary' : 'btn-outline' }}" wire:click="$set('viewMode', 'teams')" />
            </div>
        </x-slot:actions>
    </x-header>

    @if($viewMode === 'roles')
        <!-- Human Resource Role Tree Filter -->
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold">Human Resource Role Hierarchy Scope</h3>
                    <p class="text-xs text-gray-500">Filter Human Resource role tree structure by Human Resource Department scope.</p>
                </div>
                <div class="w-full md:w-72">
                    <select wire:model.live="departmentId" class="select select-bordered w-full text-sm">
                        <option value="">🌐 All Departments (Global)</option>
                        @foreach($this->departmentsList as $dept)
                            <option value="{{ $dept->id }}">🏢 {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-card>

        <!-- Human Resource Role Tree Display -->
        <div class="bg-base-100 dark:bg-zinc-900/60 p-6 rounded-2xl border border-neutral-200 dark:border-neutral-800 space-y-4 min-h-[400px]">
            @forelse($this->rootRoles as $rootRole)
                <div class="p-4 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700">
                    <span class="text-xs font-bold text-primary block mb-2">🛡️ Top-Level Human Resource Role Tree</span>
                    @include('partials.role-tree-node', ['role' => $rootRole, 'depth' => 0, 'departmentId' => $departmentId])
                </div>
            @empty
                <p class="text-sm text-gray-400 italic text-center py-12">No Human Resource role trees found for this scope.</p>
            @endforelse
        </div>
    @elseif($viewMode === 'positions')
        <!-- Position Seats Tree Filter -->
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold">Organization Position Seat Hierarchy Scope</h3>
                    <p class="text-xs text-gray-500">Filter position seat tree by Human Resource Department scope.</p>
                </div>
                <div class="w-full md:w-72">
                    <select wire:model.live="departmentId" class="select select-bordered w-full text-sm">
                        <option value="">🌐 All Departments (Global)</option>
                        @foreach($this->departmentsList as $dept)
                            <option value="{{ $dept->id }}">🏢 {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-card>

        <!-- Position Seats Tree Display -->
        <div class="bg-base-100 dark:bg-zinc-900/60 p-6 rounded-2xl border border-neutral-200 dark:border-neutral-800 space-y-4 min-h-[400px]">
            @forelse($this->rootPositions as $rootPos)
                <div class="p-4 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700">
                    <span class="text-xs font-bold text-primary block mb-2">💼 Position Seat Tree</span>
                    @include('partials.tree-node', ['node' => $rootPos, 'depth' => 0, 'departmentId' => $departmentId])
                </div>
            @empty
                <p class="text-sm text-gray-400 italic text-center py-12">No position seat trees found for this scope.</p>
            @endforelse
        </div>
    @else
        <!-- Team Member Tree Selector -->
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold">Business Team</h3>
                    <p class="text-xs text-gray-500">Select a business team to view its member reporting tree structure.</p>
                </div>
                <div class="w-full md:w-72">
                    <select wire:model.live="teamId" class="select select-bordered w-full text-sm">
                        @foreach($this->teamsList as $team)
                            <option value="{{ $team->id }}">👥 {{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-card>

        <!-- Team Trees Display -->
        <div class="bg-base-100 dark:bg-zinc-900/60 p-6 rounded-2xl border border-neutral-200 dark:border-neutral-800 space-y-4 min-h-[400px]">
            @if($this->activeTeam)
                <h3 class="text-lg font-bold">Reporting Trees for {{ $this->activeTeam->name }}</h3>

                @forelse($this->activeTeamRootNodes as $index => $rootNode)
                    <div class="p-4 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700">
                        @include('partials.team-tree-node', ['node' => $rootNode, 'depth' => 0])
                    </div>
                @empty
                    <p class="text-sm text-gray-400 italic text-center py-12">No member trees built for this team.</p>
                @endforelse
            @endif
        </div>
    @endif
</div>
