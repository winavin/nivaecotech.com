<?php

use App\Models\ClientBusiness;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;

new #[Title('Edit Client Business')] class extends Component {
    use Toast, WithFileUploads;

    public ClientBusiness $clientBusiness;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $website = '';
    public string $address = '';
    public string $notes = '';
    public ?int $owner_id = null;
    public bool $show_on_welcome = false;
    public $logo = null;

    public function mount(ClientBusiness $clientBusiness): void
    {
        $this->clientBusiness = $clientBusiness->load(['owner', 'media']);

        $this->name = $clientBusiness->name;
        $this->email = $clientBusiness->email ?? '';
        $this->phone = $clientBusiness->phone ?? '';
        $this->website = $clientBusiness->website ?? '';
        $this->address = $clientBusiness->address ?? '';
        $this->notes = $clientBusiness->notes ?? '';
        $this->owner_id = $clientBusiness->owner_id;
        $this->show_on_welcome = (bool) $clientBusiness->show_on_welcome;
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
            'show_on_welcome' => 'boolean',
            'logo' => 'nullable|image|max:3072',
        ]);

        $this->clientBusiness->update([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'website' => $this->website ?: null,
            'address' => $this->address ?: null,
            'notes' => $this->notes ?: null,
            'owner_id' => $this->owner_id ?: auth()->id(),
            'show_on_welcome' => $this->show_on_welcome,
        ]);

        if ($this->logo) {
            $this->clientBusiness->clearMediaCollection('logo');
            $media = $this->clientBusiness->addMedia($this->logo->getRealPath())
                ->usingFileName($this->logo->getClientOriginalName())
                ->withResponsiveImages()
                ->toMediaCollection('logo');

            app(ResponsiveImageGenerator::class)->generateResponsiveImages($media);
            $this->logo = null;
        }

        $this->clientBusiness->refresh();
        $this->success('Client business updated successfully.');
    }

    public function removeLogo(): void
    {
        $this->clientBusiness->clearMediaCollection('logo');
        $this->clientBusiness->refresh();
        $this->success('Client logo removed.');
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

            <div class="border-t border-neutral-200 dark:border-neutral-700 pt-4 space-y-4">
                <div class="font-bold text-sm text-base-content">Welcome Page & Branding</div>

                <div class="p-4 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-neutral-50/50 dark:bg-neutral-800/30 space-y-4">
                    <x-checkbox label="Show on Homepage / Welcome Page Marquee" wire:model="show_on_welcome" hint="Enable to feature this client brand and its logo in the homepage marquee scroller." />

                    <div>
                        <label class="block text-sm font-medium mb-1">Client Logo (PNG, JPG, SVG)</label>
                        @if($clientBusiness->getFirstMedia('logo'))
                            <div class="flex items-center gap-4 mb-3 p-3 bg-base-100 rounded-lg border border-neutral-200 dark:border-neutral-700 w-fit">
                                <img src="{{ $clientBusiness->getFirstMediaUrl('logo') }}" alt="{{ $clientBusiness->name }}" class="h-12 w-auto max-w-[140px] object-contain">
                                <x-button label="Remove Logo" icon="o-trash" class="btn-xs btn-error btn-outline" wire:click="removeLogo" wire:confirm="Remove this client logo?" />
                            </div>
                        @endif

                        <x-file wire:model="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" hint="Upload a replacement or new logo. Spatie MediaLibrary generates responsive variants automatically." />
                    </div>
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" :link="route('client-businesses.show', $clientBusiness->id)" wire:navigate />
            <x-button label="Update Business" class="btn-primary" wire:click="saveBusiness" />
        </x-slot:actions>
    </x-card>
</div>
