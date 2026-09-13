<?php

namespace App\Livewire;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class RoleSelector extends Component
{
    public ?int $selectedRoleId = null;

    public function mount(): void
    {
        /** @var User|null $user */
        $user = auth()->user();

        if ($user) {
            $this->selectedRoleId = $user->currentRole()?->id;
        }
    }

    public function updatedSelectedRoleId(?int $value): void
    {
        /** @var User|null $user */
        $user = auth()->user();

        if ($user) {
            $user->switchRole($value);
        } else {
            if ($value) {
                session(['current_role_id' => $value]);
            } else {
                session()->forget('current_role_id');
            }
        }

        $this->dispatch('role-switched', roleId: $value);

        $this->redirect(request()->header('Referer') ?: route('dashboard'), navigate: true);
    }

    public function render(): View
    {
        /** @var User|null $user */
        $user = auth()->user();

        /** @var Collection<int, Role> $roles */
        $roles = $user ? $user->allAssignableRoles() : collect();

        return view('livewire.role-selector', [
            'roles' => $roles,
        ]);
    }
}
