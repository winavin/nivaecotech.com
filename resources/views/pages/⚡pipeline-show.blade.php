<?php

use App\Models\Pipeline;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Pipeline Details')] class extends Component {
    use Toast;

    public Pipeline $pipeline;

    public function mount(Pipeline $pipeline): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');
        $this->pipeline = $pipeline->load(['department', 'stages' => fn($q) => $q->orderBy('sort_order'), 'projects']);
    }

    public function deletePipeline(): void
    {
        if ($this->pipeline->leads()->count() > 0) {
            $this->error("Cannot delete pipeline '{$this->pipeline->name}' as it contains active deal leads.");
            return;
        }

        $name = $this->pipeline->name;
        $this->pipeline->delete();
        $this->success("Pipeline '{$name}' deleted successfully.");
        $this->redirect(route('pipelines.index'), navigate: true);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->pipeline->name }}" subtitle="Workflow Pipeline Structure & Deal Stages" separator>
        <x-slot:actions>
            <x-button label="Back to Pipelines" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('pipelines.index')" wire:navigate />
            <x-button label="Edit Pipeline & Stages" icon="o-pencil" class="btn-outline btn-primary btn-sm" :link="route('pipelines.edit', $this->pipeline->id)" wire:navigate />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deletePipeline" wire:confirm="Are you sure you want to delete pipeline '{{ $this->pipeline->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Stages List -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Configured Deal Stages</h3>

            <div class="space-y-2">
                @forelse($this->pipeline->stages as $stage)
                    <div class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl border border-neutral-200/60 dark:border-neutral-700/60">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 rounded-full" style="background-color: {{ $stage->color ?? '#3b82f6' }}"></div>
                            <div>
                                <span class="font-bold text-sm text-base-content">{{ $stage->name }}</span>
                                <span class="text-xs text-gray-400 block">Sort Order: {{ $stage->sort_order }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="badge badge-ghost font-semibold">{{ $stage->probability }}% Probability</span>
                            @if($stage->is_won)
                                <span class="badge badge-success badge-sm font-semibold">Won Stage</span>
                            @elseif($stage->is_lost)
                                <span class="badge badge-error badge-sm font-semibold">Lost Stage</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic">No stages configured for this pipeline.</p>
                @endforelse
            </div>
        </x-card>

        <!-- Sidebar Meta -->
        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Pipeline Settings</h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Department</span>
                    <span class="font-bold text-base-content">{{ $this->pipeline->department?->name ?? 'Unassigned' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Type</span>
                    <span class="font-medium text-base-content capitalize">{{ $this->pipeline->type }}</span>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Status</span>
                    @if($this->pipeline->is_default)
                        <span class="badge badge-success badge-sm mt-1">Default System Pipeline</span>
                    @else
                        <span class="badge badge-ghost badge-sm mt-1">Custom Pipeline</span>
                    @endif
                </div>

                @if($this->pipeline->description)
                    <div>
                        <span class="text-gray-400 uppercase font-semibold block">Description</span>
                        <p class="text-gray-600 dark:text-gray-300 mt-1">{{ $this->pipeline->description }}</p>
                    </div>
                @endif
            </div>
        </x-card>
    </div>
</div>
