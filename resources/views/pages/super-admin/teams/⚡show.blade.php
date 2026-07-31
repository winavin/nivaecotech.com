<?php

use App\Models\Team;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Team Details')] class extends Component {
    use Toast;

    public Team $team;

    public function mount(Team $team): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');
        $this->team = $team->load(['department', 'rootNodes.user', 'rootNodes.children.user', 'projects']);
    }

    public function deleteTeam(): void
    {
        $name = $this->team->name;
        $this->team->delete();
        $this->success("Team '{$name}' deleted successfully.");
        $this->redirect(route('teams.index'), navigate: true);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->team->name }}" subtitle="Business Team & Hierarchy Tree Structure" separator>
        <x-slot:actions>
            <x-button label="Back to Teams" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('teams.index')" wire:navigate />
            <x-button label="Edit Team" icon="o-pencil" class="btn-primary btn-sm" :link="route('teams.edit', $this->team->id)" wire:navigate />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteTeam" wire:confirm="Are you sure you want to delete team '{{ $this->team->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tree Nodes / Team Members -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-2">
                <h3 class="text-base font-bold">Team Hierarchy Structure</h3>
                <x-button label="Manage Tree Members" icon="o-pencil-square" class="btn-outline btn-xs" :link="route('teams.edit', $this->team->id)" wire:navigate />
            </div>

            <div class="space-y-4">
                @forelse($this->team->rootNodes as $index => $node)
                    <div class="p-4 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700">
                        @include('partials.team-tree-node', ['node' => $node, 'depth' => 0, 'readOnly' => true])
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500 border-2 border-dashed border-neutral-300 dark:border-neutral-700 rounded-xl">
                        <x-icon name="o-user-group" class="w-10 h-10 mx-auto mb-2 text-gray-400" />
                        <p class="text-sm font-semibold">No member tree nodes established in this team yet.</p>
                        <p class="text-xs text-gray-400 mt-1">Manage tree members on the team edit page.</p>
                        <x-button label="Add Members" icon="o-user-plus" class="btn-primary btn-xs mt-3" :link="route('teams.edit', $this->team->id)" wire:navigate />
                    </div>
                @endforelse
            </div>
        </x-card>

        <!-- Sidebar Details -->
        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Team Details</h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Department</span>
                    <span class="font-bold text-base-content">{{ $this->team->department?->name ?? 'Corporate Wide' }}</span>
                </div>

                @if($this->team->description)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Description</span>
                        <p class="text-gray-600 dark:text-gray-300 mt-1">{{ $this->team->description }}</p>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-neutral-200 dark:border-neutral-700 space-y-2">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold text-gray-400 uppercase">Assigned Solar Projects</h4>
                    <x-button label="Attach" icon="o-plus" class="btn-ghost btn-xs text-primary" :link="route('teams.edit', $this->team->id)" wire:navigate />
                </div>
                <div class="space-y-2 text-xs">
                    @forelse($this->team->projects as $proj)
                        <div class="p-2.5 bg-base-200/50 rounded-lg space-y-1">
                            <a href="{{ route('projects.show', $proj->id) }}" wire:navigate class="font-bold text-info hover:underline block">
                                {{ $proj->code }} - {{ $proj->name }}
                            </a>
                            <div class="text-[11px] text-gray-500 flex items-center gap-1">
                                <x-icon name="o-calendar" class="w-3 h-3" />
                                <span>
                                    @if($proj->pivot->start_date)
                                        {{ \Carbon\Carbon::parse($proj->pivot->start_date)->format('M d, Y') }}
                                    @else
                                        Start: N/A
                                    @endif
                                    &rarr;
                                    @if($proj->pivot->end_date)
                                        {{ \Carbon\Carbon::parse($proj->pivot->end_date)->format('M d, Y') }}
                                    @else
                                        Ongoing
                                    @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic">No projects assigned to this team.</p>
                    @endforelse
                </div>
            </div>
        </x-card>
    </div>
</div>
