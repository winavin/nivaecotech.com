<?php

use App\Models\ClientBusiness;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Edit Client Business')] class extends Component {
    use Toast;

    public ClientBusiness $clientBusiness;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $website = '';
    public string $address = '';
    public string $notes = '';
    public ?int $owner_id = null;

    public function mount(ClientBusiness $clientBusiness): void
    {
        $this->clientBusiness = $clientBusiness->load('owner');

        $this->name = $clientBusiness->name;
        $this->email = $clientBusiness->email ?? '';
        $this->phone = $clientBusiness->phone ?? '';
        $this->website = $clientBusiness->website ?? '';
        $this->address = $clientBusiness->address ?? '';
        $this->notes = $clientBusiness->notes ?? '';
        $this->owner_id = $clientBusiness->owner_id;
    }

    public function saveBusiness(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        $this->clientBusiness->update([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'website' => $this->website ?: null,
            'address' => $this->address ?: null,
            'notes' => $this->notes ?: null,
            'owner_id' => $this->owner_id ?: auth()->id(),
        ]);

        $this->clientBusiness->refresh();
        $this->success('Client business updated successfully.');
    }

    #[Computed]
    public function usersList(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Edit — {{ $clientBusiness->name }}" subtitle="Update client business details and profile information." separator>
        <x-slot:actions>
            <x-button label="Back to Businesses" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('client-businesses.index')" wire:navigate />
            <x-button label="View Details" icon="o-eye" class="btn-outline btn-info btn-sm" :link="route('client-businesses.show', $clientBusiness->id)" wire:navigate />
        </x-slot:actions>
    </x-header>

    <x-card class="border border-neutral-200 dark:border-neutral-700">
        <div class="space-y-4">
            <x-input label="Business / Company Name" wire:model="name" placeholder="e.g. Acme Solar Infra Pvt Ltd" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Official Email" type="email" wire:model="email" placeholder="e.g. contact@acmesolar.com" />
                <x-input label="Phone Number" wire:model="phone" placeholder="e.g. +91 98765 43210" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Website URL" wire:model="website" placeholder="e.g. www.acmesolar.com" />

                <div>
                    <label class="block text-sm font-medium mb-1">Account Owner</label>
                    <select wire:model="owner_id" class="select select-bordered w-full">
                        <option value="">-- Select Owner --</option>
                        @foreach($this->usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-textarea label="Office Address" wire:model="address" placeholder="Corporate address, city, state..." rows="2" />
            <x-textarea label="Notes & Background" wire:model="notes" placeholder="Special requirements, industry background..." rows="2" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" :link="route('client-businesses.show', $clientBusiness->id)" wire:navigate />
            <x-button label="Update Business" class="btn-primary" wire:click="saveBusiness" />
        </x-slot:actions>
    </x-card>
</div>
