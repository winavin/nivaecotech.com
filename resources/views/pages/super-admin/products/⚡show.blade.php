<?php

use App\Models\Product;
use App\Models\Team;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('Product Details')] class extends Component {
    use Toast;

    public Product $product;

    // Edit Modal State
    public bool $editModal = false;
    public string $name = '';
    public string $category = '';
    public string $description = '';
    public ?float $price = null;
    public string $unit = '';
    public array $selectedTeams = [];

    public function mount(Product $product): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access.');
        $this->product = $product->load(['leads.clientBusiness', 'leads.stage', 'teams']);
    }

    public function openEditModal(): void
    {
        $this->name = $this->product->name;
        $this->category = $this->product->category ?? 'Solar Projects';
        $this->description = $this->product->description ?? '';
        $this->price = (float) $this->product->price;
        $this->unit = $this->product->unit ?? '';
        $this->selectedTeams = $this->product->teams->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->editModal = true;
    }

    public function saveProduct(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'selectedTeams' => 'array',
        ]);

        $this->product->update([
            'name' => $this->name,
            'category' => $this->category ?: 'Solar Projects',
            'description' => $this->description ?: null,
            'price' => $this->price ?? 0,
            'unit' => $this->unit ?: null,
        ]);

        $this->product->teams()->sync($this->selectedTeams);

        $this->product->refresh();
        $this->product->load('teams');
        $this->editModal = false;
        $this->success('Product updated successfully.');
    }

    public function deleteProduct(): void
    {
        if ($this->product->leads()->count() > 0) {
            $this->error("Cannot delete product '{$this->product->name}' as it is linked to active lead(s).");
            return;
        }

        $name = $this->product->name;
        $this->product->delete();
        $this->success("Product '{$name}' deleted successfully.");
        $this->redirect(route('products.index'), navigate: true);
    }

    #[Computed]
    public function teamsList()
    {
        return Team::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->product->name }}" subtitle="Product Catalog Specifications & Linked Leads" separator>
        <x-slot:actions>
            <x-button label="Back to Products" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('products.index')" wire:navigate />
            <x-button label="Edit Product" icon="o-pencil" class="btn-outline btn-primary btn-sm" wire:click="openEditModal" />
            <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteProduct" wire:confirm="Are you sure you want to delete product '{{ $this->product->name }}'? This action cannot be undone." />
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Product Details -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Technical Specifications & Pricing</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="p-3 bg-base-200/50 rounded-lg">
                    <span class="text-gray-400 uppercase font-semibold block">Category</span>
                    <span class="text-sm font-bold text-base-content">
                        {{ $this->product->category ?? 'Solar Projects' }}
                    </span>
                </div>

                <div class="p-3 bg-base-200/50 rounded-lg">
                    <span class="text-gray-400 uppercase font-semibold block">Unit Price</span>
                    <span class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400">
                        ₹{{ number_format($this->product->price, 2) }}
                    </span>
                </div>

                <div class="p-3 bg-base-200/50 rounded-lg">
                    <span class="text-gray-400 uppercase font-semibold block">Unit of Measurement</span>
                    <span class="text-sm font-bold text-primary">
                        {{ $this->product->unit ?? 'Per Unit' }}
                    </span>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-bold mb-2">Associated Sales Teams</h4>
                <div class="flex items-center gap-2 flex-wrap">
                    @forelse($this->product->teams as $tm)
                        <span class="badge badge-primary badge-sm">{{ $tm->name }}</span>
                    @empty
                        <span class="text-xs text-gray-400 italic">No specific team associated (available to all teams).</span>
                    @endforelse
                </div>
            </div>

            <div>
                <h4 class="text-sm font-bold mb-2">Description</h4>
                <div class="p-4 bg-base-200/40 rounded-xl text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    {{ $this->product->description ?: 'No detailed description specified.' }}
                </div>
            </div>
        </x-card>

        <!-- Linked Leads Sidebar -->
        <x-card class="border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2 flex items-center justify-between">
                <span>Linked Leads</span>
                <span class="badge badge-primary badge-sm">{{ $this->product->leads->count() }}</span>
            </h3>

            <div class="space-y-2 text-xs">
                @forelse($this->product->leads as $lead)
                    <a href="{{ route('leads.show', $lead->id) }}" wire:navigate class="block p-2.5 bg-base-200/50 rounded-lg hover:bg-base-200 transition">
                        <span class="font-bold text-base-content block">{{ $lead->name }}</span>
                        <div class="flex items-center justify-between text-[11px] text-gray-400 mt-1">
                            <span>{{ $lead->clientBusiness?->name ?? 'No Client' }}</span>
                            <span class="badge badge-xs badge-info">{{ $lead->stage?->name }}</span>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 italic">No leads associated with this product yet.</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Edit Modal -->
    <x-modal wire:model="editModal" title="Edit Product Specs" class="max-w-lg">
        <div class="space-y-4">
            <x-input label="Product Name" wire:model="name" required />
            <x-input label="Category" wire:model="category" required />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Price (₹)" type="number" step="0.01" wire:model="price" required />
                <x-input label="Unit" wire:model="unit" placeholder="e.g. Module, kWp" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Associated Teams (Priority for Team Members)</label>
                <div class="space-y-1.5 max-h-36 overflow-y-auto p-2 border border-base-300 rounded-lg">
                    @foreach($this->teamsList as $tm)
                        <label class="flex items-center gap-2 text-xs cursor-pointer">
                            <input type="checkbox" value="{{ $tm->id }}" wire:model="selectedTeams" class="checkbox checkbox-primary checkbox-xs" />
                            <span>{{ $tm->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <x-textarea label="Description" wire:model="description" rows="3" />
        </div>
        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('editModal', false)" />
            <x-button label="Save Changes" class="btn-primary" wire:click="saveProduct" />
        </x-slot:actions>
    </x-modal>
</div>
