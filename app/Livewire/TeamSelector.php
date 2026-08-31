<?php

namespace App\Livewire;

use App\Models\Team;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class TeamSelector extends Component
{
    public ?int $selectedTeamId = null;

    public function mount(): void
    {
        /** @var User|null $user */
        $user = auth()->user();

        if ($user) {
            $this->selectedTeamId = $user->currentTeam()?->id;
        }
    }

    public function updatedSelectedTeamId(?int $value): void
    {
        /** @var User|null $user */
        $user = auth()->user();

        if ($user) {
            $user->switchTeam($value);
        } else {
            if ($value) {
                session(['current_team_id' => $value]);
            } else {
                session()->forget('current_team_id');
            }
        }

        $this->dispatch('team-switched', teamId: $value);
    }

    public function render(): View
    {
        $user = auth()->user();
        /** @var Collection<int, Team> $teams */
        $teams = $user ? $user->teams : collect();

        return view('livewire.team-selector', [
            'teams' => $teams,
        ]);
    }
}
