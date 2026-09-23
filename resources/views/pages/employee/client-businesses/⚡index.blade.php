<?php

use App\Models\ClientBusiness;
use App\Models\ClientContact;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Client Businesses Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';

    // Business Form Modal State
    public bool $businessModal = false;
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $website = '';
    public string $address = '';
    public string $notes = '';
    public ?int $owner_id = null;
    public bool $show_on_welcome = false;

    // Contact Form Modal State
    public bool $contactModal = false;
    public ?int $contactBusinessId = null;
    public string $contact_name = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $contact_job_title = '';
    public string $contact_notes = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateBusinessModal(): void
    {
        $this->resetBusinessForm();
        $this->businessModal = true;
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
        ]);

        ClientBusiness::create([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'website' => $this->website ?: null,
            'address' => $this->address ?: null,
            'notes' => $this->notes ?: null,
            'owner_id' => $this->owner_id ?: auth()->id(),
            'show_on_welcome' => $this->show_on_welcome,
        ]);

        $this->businessModal = false;
        $this->resetBusinessForm();
        $this->success('Client business created successfully.');
    }



    public function openAddContactModal(int $businessId): void
    {
        $this->resetContactForm();
        $this->contactBusinessId = $businessId;
        $this->contactModal = true;
    }

    public function saveContact(): void
    {
        $this->validate([
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_job_title' => 'nullable|string|max:255',
            'contact_notes' => 'nullable|string',
        ]);

        ClientContact::create([
            'client_business_id' => $this->contactBusinessId,
            'name' => $this->contact_name,
            'email' => $this->contact_email ?: null,
            'phone' => $this->contact_phone ?: null,
            'job_title' => $this->contact_job_title ?: null,
            'notes' => $this->contact_notes ?: null,
        ]);

        $this->contactModal = false;
        $this->resetContactForm();
        $this->success('Contact added to business successfully.');
    }

    private function resetBusinessForm(): void
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->website = '';
        $this->address = '';
        $this->notes = '';
        $this->owner_id = null;
        $this->show_on_welcome = false;
        $this->resetValidation();
    }

    private function resetContactForm(): void
    {
        $this->contactBusinessId = null;
        $this->contact_name = '';
        $this->contact_email = '';
        $this->contact_phone = '';
        $this->contact_job_title = '';
        $this->contact_notes = '';
        $this->resetValidation();
    }

    #[Computed]
    public function businesses()
    {
        return ClientBusiness::query()
            ->with(['owner', 'media'])
            ->withCount(['contacts', 'leads'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%')
                    ->orWhere('phone', 'like', '%'.$this->search.'%')
                    ->orWhere('address', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(9);
    }

    #[Computed]
    public function usersList(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Client Businesses" subtitle="Manage client accounts, corporate profiles, contacts, and lead relationships." separator>
        <x-slot:actions>
            <x-button label="New Business" icon="o-plus" class="btn-primary" wire:click="openCreateBusinessModal" />
        </x-slot:actions>
    </x-header>

    <!-- Search Bar -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-96">
                <x-input icon="o-magnifying-glass" placeholder="Search by name, email, phone, city..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
            <div class="text-xs text-gray-500">
                Total Businesses: <strong class="text-primary">{{ $this->businesses->total() }}</strong>
            </div>
        </div>
    </x-card>

    <!-- Business Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>Business Name</th>
                        <th>Email & Phone</th>
                        <th>Address</th>
                        <th>Account Owner</th>
                        <th>Contacts</th>
                        <th>Leads</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->businesses as $biz)
                        <tr onclick="Livewire.navigate('{{ route('client-businesses.show', $biz->id) }}')" 
                            class="hover:bg-base-200/50 cursor-pointer transition">
                            <td>
                                <div class="flex items-center gap-3">
                                    @if($biz->getFirstMedia('logo'))
                                        <div class="w-10 h-8 rounded border border-neutral-200 dark:border-neutral-700 bg-white p-0.5 flex items-center justify-center shrink-0">
                                            <img src="{{ $biz->getFirstMediaUrl('logo') }}" alt="{{ $biz->name }}" class="max-h-full max-w-full object-contain">
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <a href="{{ route('client-businesses.show', $biz->id) }}" wire:navigate class="text-sm font-bold text-base-content hover:text-primary hover:underline">
                                                {{ $biz->name }}
                                            </a>
                                            @if($biz->show_on_welcome)
                                                <span class="badge badge-success badge-xs font-semibold">Marquee</span>
                                            @endif
                                        </div>
                                        @if($biz->website)
                                            <span class="text-[11px] text-gray-400 block">{{ $biz->website }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="font-medium text-neutral-800 dark:text-neutral-200 block">{{ $biz->email ?? 'N/A' }}</span>
                                    <span class="text-gray-400 block text-[11px]">{{ $biz->phone ?? '' }}</span>
                                </div>
                            </td>
                            <td class="truncate max-w-xs">
                                {{ $biz->address ?? 'N/A' }}
                            </td>
                            <td>
                                <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                    {{ $biz->owner?->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-neutral badge-sm">{{ $biz->contacts_count }} Contacts</span>
                            </td>
                            <td>
                                <span class="badge badge-success badge-sm font-semibold">{{ $biz->leads_count }} Leads</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
                                <x-icon name="o-building-office" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No client businesses found</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($search)
                                        No client business matches your search criteria "{{ $search }}".
                                    @else
                                        Get started by creating your first client business record.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->businesses->links() }}
    </div>

    <!-- Create Business Modal -->
    <x-modal wire:model="businessModal" title="Create Client Business" class="max-w-2xl">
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

            <div class="pt-2">
                <x-checkbox label="Feature in Welcome Page Marquee" wire:model="show_on_welcome" hint="Enable to include this client in the homepage client marquee scroller." />
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('businessModal', false)" />
            <x-button label="Create Business" class="btn-primary" wire:click="saveBusiness" />
        </x-slot:actions>
    </x-modal>

    <!-- Add Contact Modal -->
    <x-modal wire:model="contactModal" title="Add Contact Person" class="max-w-lg">
        <div class="space-y-4">
            <x-input label="Contact Person Name" wire:model="contact_name" placeholder="e.g. John Doe" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Email" type="email" wire:model="contact_email" placeholder="e.g. john@acmesolar.com" />
                <x-input label="Phone" wire:model="contact_phone" placeholder="e.g. +91 91234 56789" />
            </div>

            <x-input label="Job Title / Designation" wire:model="contact_job_title" placeholder="e.g. Project Manager / Technical Lead" />
            <x-textarea label="Notes" wire:model="contact_notes" placeholder="Role description, availability..." rows="2" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('contactModal', false)" />
            <x-button label="Add Contact" class="btn-success" wire:click="saveContact" />
        </x-slot:actions>
    </x-modal>
</div>
