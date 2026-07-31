<?php

use App\Models\Team;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Teams')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage teams.');
    }

    public function deleteTeam(int $teamId): void
    {
        $team = Team::findOrFail($teamId);
        $name = $team->name;
        $team->delete();

        $this->success("Team '{$name}' deleted successfully.");
    }

    #[Computed]
    public function teams()
    {
        return Team::with(['department'])
            ->withCount(['users', 'rootNodes', 'projects'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy('name')
            ->paginate(10);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Teams" subtitle="Manage business teams and build tree reporting structures without roles." separator>
        <x-slot:actions>
            <x-button label="New Team" icon="o-plus" class="btn-primary btn-sm" :link="route('teams.create')" wire:navigate />
        </x-slot:actions>
    </x-header>

    <!-- Search & Filter Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-96">
                <x-input icon="o-magnifying-glass" placeholder="Search teams..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
            <div class="text-xs text-gray-500">
                Total Teams: <strong class="text-primary">{{ $this->teams->total() }}</strong>
            </div>
        </div>
    </x-card>

    <!-- Teams Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Team Name</th>
                        <th>Department</th>
                        <th>Description</th>
                        <th>Tree Member Nodes</th>
                        <th>Assigned Projects</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->teams as $team)
                        <tr class="hover:bg-base-200/50 transition">
                            <td>
                                <a href="{{ route('teams.show', $team->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline block">
                                    {{ $team->name }}
                                </a>
                            </td>
                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                    {{ $team->department?->name ?? 'Corporate Wide' }}
                                </span>
                            </td>
                            <td class="truncate max-w-xs text-gray-500">
                                {{ $team->description ?? 'No description' }}
                            </td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $team->root_nodes_count }} Tree Root Nodes ({{ $team->users_count }} Members)</span>
                            </td>
                            <td>
                                <span class="badge badge-primary badge-sm font-semibold">{{ $team->projects_count }} Projects</span>
                            </td>
                            <td class="text-right space-x-1" onclick="event.stopPropagation()">
                                <x-button icon="o-eye" class="btn-ghost btn-xs text-info" title="View Team" :link="route('teams.show', $team->id)" wire:navigate />
                                <x-button icon="o-pencil" class="btn-ghost btn-xs" title="Edit Team" :link="route('teams.edit', $team->id)" wire:navigate />
                                <x-button icon="o-trash" class="btn-ghost btn-xs text-error" title="Delete Team" wire:click="deleteTeam({{ $team->id }})" wire:confirm="Are you sure you want to delete team '{{ $team->name }}'?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
                                <x-icon name="o-user-group" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No teams found</p>
                                <p class="text-xs text-gray-400 mt-1">Get started by creating your first business team.</p>
                                <x-button label="Create Team" icon="o-plus" class="btn-primary btn-sm mt-3" :link="route('teams.create')" wire:navigate />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->teams->links() }}
    </div>
</div>
