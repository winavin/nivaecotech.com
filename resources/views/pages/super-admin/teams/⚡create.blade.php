<?php

use App\Models\Department;
use App\Models\Team;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Create Team')] class extends Component {
    use Toast;

    public string $name = '';
    public ?int $department_id = null;
    public string $description = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can create teams.');
    }

    public function saveTeam(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $teamSlug = Str::slug($this->name);
        if (Team::where('slug', $teamSlug)->exists()) {
            $teamSlug = $teamSlug.'-'.rand(10, 99);
        }

        $team = Team::create([
            'name' => $this->name,
            'slug' => $teamSlug,
            'department_id' => $this->department_id ?: null,
            'description' => $this->description ?: null,
        ]);

        $this->success("Team '{$team->name}' created successfully.");
        $this->redirect(route('teams.show', $team->id), navigate: true);
    }

    #[Computed]
    public function departmentsList(): \Illuminate\Database\Eloquent\Collection
    {
        return Department::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Create Business Team" subtitle="Set up a new business team with associated department and reporting hierarchy." separator>
        <x-slot:actions>
            <x-button label="Back to Teams" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('teams.index')" wire:navigate />
            <x-button label="Save Team" icon="o-check" class="btn-primary btn-sm" wire:click="saveTeam" />
        </x-slot:actions>
    </x-header>

    <div class="max-w-3xl mx-auto">
        <x-card title="Team Details" subtitle="General team profile information" class="border border-neutral-200 dark:border-neutral-700">
            <div class="space-y-4">
                <x-input label="Team Name" wire:model="name" placeholder="e.g. Solar Engineering & Maintenance Team" required />

                <div>
                    <label class="block text-sm font-medium mb-1">Associated Department (Optional)</label>
                    <select wire:model="department_id" class="select select-bordered w-full text-sm">
                        <option value="">-- Select Department --</option>
                        @foreach($this->departmentsList as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <x-textarea label="Description" wire:model="description" placeholder="Brief explanation of the team's operational scope..." rows="4" />
            </div>

            <x-slot:actions>
                <x-button label="Cancel" :link="route('teams.index')" wire:navigate />
                <x-button label="Save Team" class="btn-primary" wire:click="saveTeam" icon="o-check" />
            </x-slot:actions>
        </x-card>
    </div>
</div>
