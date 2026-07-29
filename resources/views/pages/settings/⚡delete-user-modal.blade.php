<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public bool $confirmingUserDeletion = false;
    public string $password = '';

    #[On('open-delete-user-modal')]
    public function showModal(): void
    {
        $this->resetErrorBag();
        $this->password = '';
        $this->confirmingUserDeletion = true;
    }

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<x-modal wire:model="confirmingUserDeletion" class="backdrop-blur">
    <form method="POST" wire:submit="deleteUser" class="space-y-6">
        <div>
            <h3 class="text-lg font-semibold dark:text-white">{{ __('Are you sure you want to delete your account?') }}</h3>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>
        </div>

        <x-input wire:model="password" label="{{ __('Password') }}" type="password" icon="o-key" />

        <div class="flex justify-end gap-2">
            <x-button label="{{ __('Cancel') }}" @click="$wire.confirmingUserDeletion = false" />
            <x-button class="btn-error" type="submit" data-test="confirm-delete-user-button">
                {{ __('Delete account') }}
            </x-button>
        </div>
    </form>
</x-modal>
