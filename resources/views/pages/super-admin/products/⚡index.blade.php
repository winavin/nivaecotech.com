<?php

use App\Models\Product;
use App\Models\Team;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Solar Products Catalog')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';

    // Product Modal State
    public bool $productModal = false;
    public ?int $editingProductId = null;
    public string $name = '';
    public string $category = 'Solar Projects';
    public string $description = '';
    public ?float $price = null;
    public string $unit = '';
    public array $selectedTeams = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can manage products.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->productModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetForm();
        $prod = Product::with('teams')->findOrFail($id);
        $this->editingProductId = $prod->id;
        $this->name = $prod->name;
        $this->category = $prod->category ?? 'Solar Projects';
        $this->description = $prod->description ?? '';
        $this->price = (float) $prod->price;
        $this->unit = $prod->unit ?? '';
        $this->selectedTeams = $prod->teams->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->productModal = true;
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

        $prod = Product::updateOrCreate(
            ['id' => $this->editingProductId],
            [
                'name' => $this->name,
                'category' => $this->category ?: 'Solar Projects',
                'description' => $this->description ?: null,
                'price' => $this->price ?? 0,
                'unit' => $this->unit ?: null,
            ]
        );

        $prod->teams()->sync($this->selectedTeams);

        $isEdit = (bool) $this->editingProductId;
        $this->productModal = false;
        $this->resetForm();
        $this->success($isEdit ? 'Product updated successfully.' : 'Product added successfully.');
    }

    public function deleteProduct(int $id): void
    {
        $prod = Product::withCount('leads')->findOrFail($id);

        if ($prod->leads_count > 0) {
            $this->error("Cannot delete product '{$prod->name}' as it is linked to {$prod->leads_count} lead(s).");
            return;
        }

        $prodName = $prod->name;
        $prod->delete();
        $this->success("Product '{$prodName}' deleted successfully.");
    }

    private function resetForm(): void
    {
        $this->editingProductId = null;
        $this->name = '';
        $this->category = 'Solar Projects';
        $this->description = '';
        $this->price = null;
        $this->unit = '';
        $this->selectedTeams = [];
        $this->resetValidation();
    }

    #[Computed]
    public function products()
    {
        return Product::query()
            ->with(['teams'])
            ->withCount('leads')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('category', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('unit', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(9);
    }

    #[Computed]
    public function teamsList()
    {
        return Team::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Products & Services Catalog" subtitle="Super Admin management of solar hardware, EPC equipment, and maintenance products." separator>
        <x-slot:actions>
            <x-button label="New Product" icon="o-plus" class="btn-primary" wire:click="openCreateModal" />
        </x-slot:actions>
    </x-header>

    <!-- Search Bar -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-96">
                <x-input icon="o-magnifying-glass" placeholder="Search product name, category, unit..." type="search" name="search_query" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
            <div class="text-xs text-gray-500">
                Total Products: <strong class="text-primary">{{ $this->products->total() }}</strong>
            </div>
        </div>
    </x-card>

    <!-- Product List Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div>
            @forelse($this->products as $prod)
                <x-list-item
                    :item="$prod"
                    value="name"
                    sub-value="description"
                    link="{{ route('products.show', $prod->id) }}"
                    :no-separator="$loop->last"
                    class="hover:bg-base-200/50 transition py-3"
                >
                    <x-slot:avatar>
                        <div class="p-2.5 rounded-lg bg-primary/10 text-primary">
                            <x-icon name="o-cube" class="w-5 h-5" />
                        </div>
                    </x-slot:avatar>

                    <x-slot:actions>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                @if($prod->category)
                                    <span class="badge badge-outline badge-sm text-xs">{{ $prod->category }}</span>
                                @endif
                                @foreach($prod->teams as $tm)
                                    <span class="badge badge-primary badge-sm text-xs">{{ $tm->name }}</span>
                                @endforeach
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400">
                                    ₹{{ number_format($prod->price, 2) }}
                                </span>
                                @if($prod->unit)
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-normal"> / {{ $prod->unit }}</span>
                                @endif
                            </div>
                            @if($prod->leads_count > 0)
                                <span class="badge badge-neutral badge-sm hidden sm:inline-flex">{{ $prod->leads_count }} Leads</span>
                            @endif
                            <x-icon name="o-chevron-right" class="w-4 h-4 text-gray-400" />
                        </div>
                    </x-slot:actions>
                </x-list-item>
            @empty
                <div class="text-center py-12 text-gray-500">
                    <x-icon name="o-cube" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                    <p class="text-lg font-semibold">No products found</p>
                    <p class="text-xs text-gray-400 mt-1">
                        @if($search)
                            No product matches your search criteria "{{ $search }}".
                        @else
                            Get started by adding your first solar product or service to the catalog.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>
    </x-card>

    <!-- Pagination -->
    <div>
        {{ $this->products->links() }}
    </div>

    <!-- Create / Edit Product Modal -->
    <x-modal wire:model="productModal" title="{{ $editingProductId ? 'Edit Product' : 'Add New Product' }}" class="max-w-lg">
        <div class="space-y-4">
            <x-input label="Product / Service Name" wire:model="name" placeholder="e.g. Rooftop: New" required />

            <x-input label="Category" wire:model="category" placeholder="e.g. Solar Projects" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Price (₹)" type="number" step="0.01" wire:model="price" placeholder="e.g. 45000" required />
                <x-input label="Unit of Measurement" wire:model="unit" placeholder="e.g. kWp, kWp/Year" />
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

            <x-textarea label="Product Description & Specs" wire:model="description" placeholder="Technical details, warranty notes, manufacturer..." rows="3" />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('productModal', false)" />
            <x-button label="{{ $editingProductId ? 'Update Product' : 'Add Product' }}" class="btn-primary" wire:click="saveProduct" />
        </x-slot:actions>
    </x-modal>
</div>
