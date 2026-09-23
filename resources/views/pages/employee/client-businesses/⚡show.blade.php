<?php

use App\Models\ClientBusiness;
use App\Models\ClientContact;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Client Business Details')] class extends Component {
    use Toast;

    public ClientBusiness $clientBusiness;

    // Contact Edit Modal State
    public bool $contactModal = false;
    public ?int $editingContactId = null;
    public string $contact_name = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $contact_job_title = '';
    public string $contact_notes = '';

    public function mount(ClientBusiness $clientBusiness): void
    {
        $this->clientBusiness = $clientBusiness->load(['owner', 'contacts', 'leads.pipeline', 'leads.stage', 'leads.product', 'leads.project', 'media']);
    }

    public function openAddContactModal(): void
    {
        $this->resetContactForm();
        $this->contactModal = true;
    }

    public function openEditContactModal(int $contactId): void
    {
        $this->resetContactForm();
        $contact = ClientContact::findOrFail($contactId);

        $this->editingContactId = $contact->id;
        $this->contact_name = $contact->name;
        $this->contact_email = $contact->email ?? '';
        $this->contact_phone = $contact->phone ?? '';
        $this->contact_job_title = $contact->job_title ?? '';
        $this->contact_notes = $contact->notes ?? '';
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

        ClientContact::updateOrCreate(
            ['id' => $this->editingContactId],
            [
                'client_business_id' => $this->clientBusiness->id,
                'name' => $this->contact_name,
                'email' => $this->contact_email ?: null,
                'phone' => $this->contact_phone ?: null,
                'job_title' => $this->contact_job_title ?: null,
                'notes' => $this->contact_notes ?: null,
            ]
        );

        $isEdit = (bool) $this->editingContactId;
        $this->contactModal = false;
        $this->resetContactForm();
        $this->clientBusiness->load('contacts');
        $this->success($isEdit ? 'Contact updated successfully.' : 'Contact added successfully.');
    }

    public function deleteContact(int $contactId): void
    {
        $contact = ClientContact::findOrFail($contactId);
        $name = $contact->name;
        $contact->delete();
        $this->clientBusiness->load('contacts');
        $this->success("Contact '{$name}' deleted successfully.");
    }

    public function deleteBusiness(): void
    {
        $biz = $this->clientBusiness->loadCount(['contacts', 'leads']);

        if ($biz->leads_count > 0) {
            $this->error("Cannot delete '{$biz->name}' because it has {$biz->leads_count} lead(s) associated with it.");
            return;
        }

        $biz->delete();
        $this->success("Client business deleted successfully.");
        $this->redirect(route('client-businesses.index'), navigate: true);
    }

    private function resetContactForm(): void
    {
        $this->editingContactId = null;
        $this->contact_name = '';
        $this->contact_email = '';
        $this->contact_phone = '';
        $this->contact_job_title = '';
        $this->contact_notes = '';
        $this->resetValidation();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $clientBusiness->name }}" subtitle="Client Business Overview & Contact Persons" separator>
        <x-slot:actions>
            <x-button label="Back to Businesses" icon="o-arrow-left" class="btn-ghost" :link="route('client-businesses.index')" wire:navigate />
            <x-button label="Add Contact" icon="o-user-plus" class="btn-primary" wire:click="openAddContactModal" />
            <x-button label="Edit" icon="o-pencil" class="btn-outline btn-primary btn-sm" :link="route('client-businesses.edit', $clientBusiness->id)" wire:navigate />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteBusiness" wire:confirm="Are you sure you want to delete client business '{{ $clientBusiness->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <!-- Info Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card class="lg:col-span-1 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-2">
                <h3 class="text-base font-bold">Business Profile</h3>
                @if($clientBusiness->show_on_welcome)
                    <span class="badge badge-success badge-sm font-semibold">Welcome Marquee</span>
                @endif
            </div>

            @if($clientBusiness->getFirstMedia('logo'))
                <div class="p-3 bg-neutral-50 dark:bg-neutral-800/40 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-center">
                    <img src="{{ $clientBusiness->getFirstMediaUrl('logo') }}" alt="{{ $clientBusiness->name }}" class="h-16 w-auto max-w-[200px] object-contain">
                </div>
            @endif
            
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 block font-semibold uppercase">Owner</span>
                    <span class="font-medium text-neutral-800 dark:text-neutral-200">{{ $clientBusiness->owner?->name ?? 'Unassigned' }}</span>
                </div>

                @if($clientBusiness->email)
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Email</span>
                        <span class="font-medium text-neutral-800 dark:text-neutral-200">{{ $clientBusiness->email }}</span>
                    </div>
                @endif

                @if($clientBusiness->phone)
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Phone</span>
                        <span class="font-medium text-neutral-800 dark:text-neutral-200">{{ $clientBusiness->phone }}</span>
                    </div>
                @endif

                @if($clientBusiness->website)
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Website</span>
                        <a href="{{ Str::startsWith($clientBusiness->website, 'http') ? $clientBusiness->website : 'https://' . $clientBusiness->website }}" target="_blank" class="text-primary hover:underline font-medium">
                            {{ $clientBusiness->website }}
                        </a>
                    </div>
                @endif

                @if($clientBusiness->address)
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Address</span>
                        <span class="font-medium text-neutral-800 dark:text-neutral-200">{{ $clientBusiness->address }}</span>
                    </div>
                @endif

                @if($clientBusiness->notes)
                    <div class="pt-2 border-t border-neutral-200 dark:border-neutral-700">
                        <span class="text-gray-400 block font-semibold uppercase">Notes</span>
                        <p class="text-neutral-600 dark:text-neutral-400 italic mt-0.5">{{ $clientBusiness->notes }}</p>
                    </div>
                @endif
            </div>
        </x-card>

        <!-- Contacts & Associated Leads -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Contact Persons Card -->
            <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
                <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-2">
                    <h3 class="text-base font-bold">Contact Persons ({{ $clientBusiness->contacts->count() }})</h3>
                    <x-button label="Add Contact" icon="o-plus" class="btn-xs btn-outline btn-primary" wire:click="openAddContactModal" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($clientBusiness->contacts as $contact)
                        <div class="p-3 border border-neutral-200 dark:border-neutral-700 rounded-xl space-y-2 bg-neutral-50/50 dark:bg-neutral-800/30">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="font-bold text-sm text-base-content">{{ $contact->name }}</h4>
                                    @if($contact->job_title)
                                        <p class="text-xs text-primary font-medium">{{ $contact->job_title }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1">
                                    <x-button icon="o-pencil" class="btn-xs btn-ghost text-primary" wire:click="openEditContactModal({{ $contact->id }})" />
                                    <x-button icon="o-trash" class="btn-xs btn-ghost text-error" wire:click="deleteContact({{ $contact->id }})" wire:confirm="Delete contact '{{ $contact->name }}'?" />
                                </div>
                            </div>

                            <div class="text-xs space-y-1 text-gray-500">
                                @if($contact->email)
                                    <div class="flex items-center gap-1">
                                        <x-icon name="o-envelope" class="w-3.5 h-3.5" />
                                        <span>{{ $contact->email }}</span>
                                    </div>
                                @endif
                                @if($contact->phone)
                                    <div class="flex items-center gap-1">
                                        <x-icon name="o-phone" class="w-3.5 h-3.5" />
                                        <span>{{ $contact->phone }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($contact->notes)
                                <p class="text-[11px] text-gray-400 italic pt-1 border-t border-neutral-200 dark:border-neutral-700">{{ $contact->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full text-center py-6 text-xs text-gray-400 italic">
                            No contact persons added yet. Click "Add Contact" to record client contacts.
                        </div>
                    @endforelse
                </div>
            </x-card>

            <!-- Associated Leads Card -->
            <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
                <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-2">
                    <h3 class="text-base font-bold">Associated Leads ({{ $clientBusiness->leads->count() }})</h3>
                    <x-button label="View Kanban" icon="o-rectangle-stack" class="btn-xs btn-ghost text-primary" :link="route('leads.kanban')" wire:navigate />
                </div>

                <div class="space-y-3">
                    @forelse($clientBusiness->leads as $lead)
                        <div class="p-3 border border-neutral-200 dark:border-neutral-700 rounded-xl flex flex-col md:flex-row md:items-center justify-between gap-3 bg-base-100">
                            <div>
                                <h4 class="font-bold text-sm text-base-content">{{ $lead->name }}</h4>
                                <div class="flex items-center gap-2 text-xs text-gray-500 mt-0.5">
                                    <span>Pipeline: <strong class="text-neutral-700 dark:text-neutral-300">{{ $lead->pipeline?->name ?? 'N/A' }}</strong></span>
                                    <span>•</span>
                                    <span>Stage: <strong style="color: {{ $lead->stage?->color ?? '#3b82f6' }}">{{ $lead->stage?->name ?? 'N/A' }}</strong></span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 text-xs">
                                @if($lead->estimated_value)
                                    <span class="font-bold text-emerald-600">₹{{ number_format($lead->estimated_value, 2) }}</span>
                                @endif
                                <span class="badge badge-sm badge-outline capitalize">{{ $lead->temperature?->value ?? 'Warm' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-gray-400 italic">
                            No leads linked to this client business yet.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <!-- Contact Edit Modal -->
    <x-modal wire:model="contactModal" title="{{ $editingContactId ? 'Edit Contact Person' : 'Add Contact Person' }}" class="max-w-lg">
        <div class="space-y-4">
            <x-input label="Contact Person Name" wire:model="contact_name" placeholder="e.g. John Doe" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Email" type="email" wire:model="contact_email" placeholder="e.g. john@acmesolar.com" />
                <x-input label="Phone" wire:model="contact_phone" placeholder="e.g. +91 91234 56789" />
            </div>

            <x-input label="Job Title / Designation" wire:model="contact_job_title" placeholder="e.g. Project Director" />
            <x-textarea label="Notes" wire:model="contact_notes" placeholder="Notes..." rows="2" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('contactModal', false)" />
            <x-button label="{{ $editingContactId ? 'Update Contact' : 'Add Contact' }}" class="btn-primary" wire:click="saveContact" />
        </x-slot:actions>
    </x-modal>
</div>
