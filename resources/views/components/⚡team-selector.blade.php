<?php

use App\Models\Team;
use Livewire\Component;

new class extends Component
{
    public ?int $selectedTeamId = null;

    public function mount(): void
    {
        if (auth()->check()) {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $this->selectedTeamId = session('current_team_id') ?? $user->current_team_id ?? $user->currentTeam?->id;

            if ($this->selectedTeamId) {
                if (! session()->has('current_team_id')) {
                    session(['current_team_id' => $this->selectedTeamId]);
                }
            } else {
                $teams = ($user->isSuperAdmin() || $user->isAdmin())
                    ? Team::orderBy('name')->get()
                    : $user->teams()->orderBy('name')->get();

                $firstTeam = $teams->first();
                if ($firstTeam) {
                    $this->selectedTeamId = $firstTeam->id;
                    $user->switchTeam($firstTeam->id);
                }
            }
        } else {
            $this->selectedTeamId = session('current_team_id');
        }
    }

    public function updatedSelectedTeamId($value): void
    {
        $val = $value ? (int) $value : null;

        if (auth()->check()) {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $user->switchTeam($val);
        } else {
            session(['current_team_id' => $val]);
        }

        $this->dispatch('team-changed', teamId: $val);
    }
}; ?>

<div class="w-full">
    @auth
        @php
            $user = auth()->user();
            $teams = ($user->isSuperAdmin() || $user->isAdmin())
                ? \App\Models\Team::orderBy('name')->get()
                : $user->teams()->orderBy('name')->get();
        @endphp

        @if($teams->count() > 0)
            <div class="form-control w-full space-y-1">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Current Team</label>
                <select wire:model.live="selectedTeamId" class="select select-bordered select-xs w-full font-semibold text-xs text-primary bg-base-100 dark:bg-zinc-800 focus:outline-none">
                    <option value="">-- All Teams --</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    @endauth
</div>