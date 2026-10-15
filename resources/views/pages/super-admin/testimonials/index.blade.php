<?php

use App\Models\ClientBusiness;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Client Testimonials Management')] class extends Component {
    use Toast, WithFileUploads, WithPagination;

    public string $search = '';
    public string $statusFilter = 'all'; // 'all', 'published', 'draft'
    public string $rowFilter = 'all'; // 'all', '1', '2'

    // Form Modal State
    public bool $modalOpen = false;
    public ?int $editingId = null;

    public ?int $client_business_id = null;
    public string $author = '';
    public string $role = '';
    public string $company = '';
    public string $quote = '';
    public string $tag = '';
    public string $metric = '';
    public string $initials = '';
    public string $logo = '';
    public $new_logo_upload = null;
    public int $rating = 5;
    public int $row = 1;
    public int $sort_order = 0;
    public string $status = 'published'; // 'published' or 'draft'
    public bool $is_active = true;

    // Delete confirmation state
    public bool $deleteModalOpen = false;
    public ?int $deletingId = null;
    public string $deletingAuthor = '';

    public function mount(): void
    {
        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && $user->isAdmin(), 403, 'Unauthorized access. Only administrators can manage testimonials.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedRowFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->modalOpen = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetForm();
        $t = Testimonial::findOrFail($id);

        $this->editingId = $t->id;
        $this->client_business_id = $t->client_business_id;
        $this->author = $t->author;
        $this->role = $t->role;
        $this->company = $t->company;
        $this->quote = $t->quote;
        $this->tag = $t->tag ?? '';
        $this->metric = $t->metric ?? '';
        $this->initials = $t->initials ?? '';
        $this->logo = $t->logo ?? '';
        $this->rating = (int) $t->rating;
        $this->row = (int) $t->row;
        $this->sort_order = (int) $t->sort_order;
        $this->status = $t->status ?? 'published';
        $this->is_active = (bool) $t->is_active;

        $this->modalOpen = true;
    }

    public function save(): void
    {
        $this->validate([
            'client_business_id' => 'nullable|exists:client_businesses,id',
            'author' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'quote' => 'required|string',
            'tag' => 'nullable|string|max:100',
            'metric' => 'nullable|string|max:100',
            'initials' => 'nullable|string|max:10',
            'logo' => 'nullable|string|max:255',
            'new_logo_upload' => 'nullable|image|max:2048',
            'rating' => 'required|integer|min:1|max:5',
            'row' => 'required|integer|in:1,2',
            'sort_order' => 'required|integer|min:0',
            'status' => 'required|string|in:published,draft',
            'is_active' => 'boolean',
        ]);

        $logoPath = $this->logo;

        if ($this->new_logo_upload) {
            $filename = Str::slug($this->company) . '-' . time() . '.' . $this->new_logo_upload->getClientOriginalExtension();
            $path = $this->new_logo_upload->storeAs('testimonials', $filename, 'public');
            $logoPath = $path;
        }

        // Auto compute initials if left empty
        $initials = trim($this->initials);
        if (empty($initials)) {
            $parts = preg_split('/\s+/', trim($this->author));
            $initials = count($parts) > 1
                ? strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1))
                : strtoupper(substr($this->author, 0, 2));
        }

        Testimonial::updateOrCreate(
            ['id' => $this->editingId],
            [
                'client_business_id' => $this->client_business_id,
                'author' => $this->author,
                'role' => $this->role,
                'company' => $this->company,
                'quote' => $this->quote,
                'tag' => $this->tag ?: null,
                'metric' => $this->metric ?: null,
                'initials' => $initials ?: null,
                'logo' => $logoPath ?: null,
                'rating' => $this->rating,
                'row' => $this->row,
                'sort_order' => $this->sort_order,
                'status' => $this->status,
                'is_active' => $this->status === 'published',
            ]
        );

        $isEdit = (bool) $this->editingId;
        $this->modalOpen = false;
        $this->resetForm();
        $this->success($isEdit ? 'Testimonial updated successfully.' : 'Testimonial created successfully.');
    }

    public function toggleStatus(int $id): void
    {
        $t = Testimonial::findOrFail($id);
        $newStatus = $t->status === 'published' ? 'draft' : 'published';
        $t->status = $newStatus;
        $t->is_active = ($newStatus === 'published');
        $t->save();

        $msg = $newStatus === 'published'
            ? 'published and is now visible on the homepage.'
            : 'moved to draft and hidden from the homepage.';
        $this->success("Testimonial from {$t->author} ({$t->company}) {$msg}");
    }

    public function toggleActive(int $id): void
    {
        $this->toggleStatus($id);
    }

    public function confirmDelete(int $id): void
    {
        $t = Testimonial::findOrFail($id);
        $this->deletingId = $t->id;
        $this->deletingAuthor = "{$t->author} ({$t->company})";
        $this->deleteModalOpen = true;
    }

    public function deleteTestimonial(): void
    {
        if (! $this->deletingId) {
            return;
        }

        $t = Testimonial::findOrFail($this->deletingId);
        $author = $t->author;
        $t->delete();

        $this->deleteModalOpen = false;
        $this->deletingId = null;
        $this->deletingAuthor = '';
        $this->success("Testimonial from '{$author}' deleted successfully.");
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->client_business_id = null;
        $this->author = '';
        $this->role = '';
        $this->company = '';
        $this->quote = '';
        $this->tag = '';
        $this->metric = '';
        $this->initials = '';
        $this->logo = '';
        $this->new_logo_upload = null;
        $this->rating = 5;
        $this->row = 1;
        $this->sort_order = 0;
        $this->status = 'published';
        $this->is_active = true;
        $this->resetValidation();
    }

    public function updatedClientBusinessId(?int $id): void
    {
        if ($id && ($client = ClientBusiness::find($id))) {
            if (empty($this->company) || $this->company === '') {
                $this->company = $client->name;
            }
        }
    }

    #[Computed]
    public function clientBusinesses()
    {
        return ClientBusiness::orderBy('name')->get();
    }

    #[Computed]
    public function testimonials()
    {
        return Testimonial::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('author', 'like', '%' . $this->search . '%')
                      ->orWhere('company', 'like', '%' . $this->search . '%')
                      ->orWhere('role', 'like', '%' . $this->search . '%')
                      ->orWhere('quote', 'like', '%' . $this->search . '%')
                      ->orWhere('tag', 'like', '%' . $this->search . '%')
                      ->orWhere('metric', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter === 'published', fn ($q) => $q->where('status', 'published'))
            ->when($this->statusFilter === 'draft', fn ($q) => $q->where('status', 'draft'))
            ->when($this->rowFilter !== 'all', fn ($q) => $q->where('row', (int) $this->rowFilter))
            ->orderBy('row')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);
    }

    #[Computed]
    public function availableClientLogos(): array
    {
        $path = public_path('images/clients');
        if (! File::isDirectory($path)) {
            return [];
        }

        $files = File::files($path);
        $logos = [];
        foreach ($files as $file) {
            $logos[] = $file->getFilename();
        }
        sort($logos);

        return $logos;
    }

    #[Computed]
    public function totalCount(): int
    {
        return Testimonial::count();
    }

    #[Computed]
    public function publishedCount(): int
    {
        return Testimonial::where('status', 'published')->count();
    }

    #[Computed]
    public function draftCount(): int
    {
        return Testimonial::where('status', 'draft')->count();
    }

    #[Computed]
    public function row1Count(): int
    {
        return Testimonial::where('row', 1)->count();
    }

    #[Computed]
    public function row2Count(): int
    {
        return Testimonial::where('row', 2)->count();
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="Client Testimonials" subtitle="Manage verified industrial client reviews, ratings, status (Draft vs Published), and marquee scroller display." separator>
        <x-slot:actions>
            <x-button label="Add Testimonial" icon="o-plus" class="btn-primary" wire:click="openCreateModal" />
        </x-slot:actions>
    </x-header>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-800 p-4">
            <div class="text-xs font-medium text-gray-500 uppercase">Total Testimonials</div>
            <div class="text-2xl font-bold mt-1 text-primary">{{ $this->totalCount }}</div>
        </x-card>
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-800 p-4">
            <div class="text-xs font-medium text-gray-500 uppercase">Published (Live)</div>
            <div class="text-2xl font-bold mt-1 text-emerald-600 dark:text-emerald-400">{{ $this->publishedCount }}</div>
        </x-card>
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-800 p-4">
            <div class="text-xs font-medium text-gray-500 uppercase">Drafts (Hidden)</div>
            <div class="text-2xl font-bold mt-1 text-amber-600 dark:text-amber-400">{{ $this->draftCount }}</div>
        </x-card>
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-800 p-4">
            <div class="text-xs font-medium text-gray-500 uppercase">Marquee Rows (1 / 2)</div>
            <div class="text-2xl font-bold mt-1 text-indigo-600 dark:text-indigo-400">{{ $this->row1Count }} / {{ $this->row2Count }}</div>
        </x-card>
    </div>

    <!-- Search & Filters -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="w-full md:w-80">
                <x-input icon="o-magnifying-glass" placeholder="Search client, author, quote, tag..." type="search" wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Row:</span>
                    <select wire:model.live="rowFilter" class="select select-bordered select-sm text-xs">
                        <option value="all">All Rows</option>
                        <option value="1">Row 1 (Leftward)</option>
                        <option value="2">Row 2 (Rightward)</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Status:</span>
                    <select wire:model.live="statusFilter" class="select select-bordered select-sm text-xs">
                        <option value="all">All Status</option>
                        <option value="published">Published (Live)</option>
                        <option value="draft">Draft (Hidden)</option>
                    </select>
                </div>
            </div>
        </div>
    </x-card>

    <!-- Testimonials Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full text-sm">
                <thead>
                    <tr class="bg-base-200/60 dark:bg-zinc-800/60 text-xs font-semibold uppercase text-gray-500">
                        <th>Client / Author</th>
                        <th>Review Quote</th>
                        <th>Highlight Badges</th>
                        <th class="text-center">Row</th>
                        <th class="text-center">Rating</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->testimonials as $item)
                        <tr class="hover:bg-base-200/40 transition">
                            <!-- Client / Author -->
                            <td class="align-top py-3.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-600 font-bold flex items-center justify-center text-sm shrink-0">
                                        {{ $item->avatar_initials }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-ink dark:text-white">{{ $item->author }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->role }}</div>
                                        <div class="text-xs font-semibold text-primary mt-0.5">{{ $item->company }}</div>
                                        @if($item->logo)
                                            <div class="mt-1 flex items-center gap-1">
                                                <img src="{{ $item->logo_url }}" alt="{{ $item->company }}" class="h-4 max-w-[80px] object-contain opacity-75">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Quote -->
                            <td class="align-top py-3.5 max-w-xs md:max-w-md">
                                <p class="text-xs text-gray-600 dark:text-gray-300 italic line-clamp-3">
                                    &ldquo;{{ $item->quote }}&rdquo;
                                </p>
                            </td>

                            <!-- Highlight Badges -->
                            <td class="align-top py-3.5">
                                <div class="flex flex-col gap-1.5 items-start">
                                    @if($item->tag)
                                        <span class="badge badge-outline badge-sm text-[11px] font-medium">{{ $item->tag }}</span>
                                    @endif
                                    @if($item->metric)
                                        <span class="badge badge-accent badge-sm text-[11px] font-medium flex items-center gap-1">
                                            <x-icon name="o-bolt" class="w-3 h-3" />
                                            {{ $item->metric }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Row -->
                            <td class="align-top py-3.5 text-center">
                                @if($item->row === 1)
                                    <span class="badge badge-primary badge-sm text-[11px]">Row 1 &larr;</span>
                                @else
                                    <span class="badge badge-secondary badge-sm text-[11px]">Row 2 &rarr;</span>
                                @endif
                                <div class="text-[10px] text-gray-400 mt-1">Order: {{ $item->sort_order }}</div>
                            </td>

                            <!-- Rating -->
                            <td class="align-top py-3.5 text-center">
                                <div class="flex items-center justify-center gap-0.5 text-amber-400">
                                    @for($i=0; $i<$item->rating; $i++)
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </td>

                            <!-- Status Toggle (Published / Draft) -->
                            <td class="align-top py-3.5 text-center">
                                @if($item->status === 'published')
                                    <button
                                        type="button"
                                        wire:click="toggleStatus({{ $item->id }})"
                                        class="badge badge-success text-white text-xs font-semibold cursor-pointer hover:opacity-80 transition inline-flex items-center gap-1"
                                        title="Status: Published. Click to switch to Draft."
                                    >
                                        <x-icon name="o-check" class="w-3 h-3" />
                                        Published
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        wire:click="toggleStatus({{ $item->id }})"
                                        class="badge badge-warning text-zinc-900 text-xs font-semibold cursor-pointer hover:opacity-80 transition inline-flex items-center gap-1"
                                        title="Status: Draft (Hidden from homepage). Click to Publish."
                                    >
                                        <x-icon name="o-eye-slash" class="w-3 h-3" />
                                        Draft
                                    </button>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="align-top py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <x-button icon="o-pencil" class="btn-ghost btn-xs text-primary" wire:click="openEditModal({{ $item->id }})" tooltip="Edit Testimonial" />
                                    <x-button icon="o-trash" class="btn-ghost btn-xs text-error" wire:click="confirmDelete({{ $item->id }})" tooltip="Delete Testimonial" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-500">
                                <x-icon name="o-chat-bubble-bottom-center-text" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-base font-semibold">No testimonials found</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($search || $statusFilter !== 'all' || $rowFilter !== 'all')
                                        Try adjusting your search query or filter options.
                                    @else
                                        Add your first client testimonial to display on the website.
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
        {{ $this->testimonials->links() }}
    </div>

    <!-- Create / Edit Modal -->
    <x-modal wire:model="modalOpen" title="{{ $editingId ? 'Edit Client Testimonial' : 'Add New Client Testimonial' }}" class="max-w-2xl">
        <div class="space-y-4">
            <!-- Client Business Link -->
            <x-select 
                label="Associated Client Business (CRM)" 
                wire:model.live="client_business_id" 
                :options="$this->clientBusinesses" 
                placeholder="-- Select a registered client business (or leave blank) --"
                option-value="id"
                option-label="name"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="Author Name *" wire:model="author" placeholder="e.g. Amit Deshpande" required />
                <x-input label="Role / Designation *" wire:model="role" placeholder="e.g. Vice President" required />
                <x-input label="Company Name *" wire:model="company" placeholder="e.g. Menon Pistons Ltd." required />
            </div>

            <x-textarea label="Testimonial Quote *" wire:model="quote" placeholder="Enter client's verified review quote..." rows="4" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Project Tag (e.g. Capacity/Scope)" wire:model="tag" placeholder="e.g. 4.8 MW Captive Park" />
                <x-input label="Impact Metric (e.g. Savings/Yield)" wire:model="metric" placeholder="e.g. 42% Tariff Cut" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <x-input label="Initials" wire:model="initials" placeholder="e.g. AD" hint="Auto if empty" />

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Row *</label>
                    <select wire:model="row" class="select select-bordered select-sm w-full">
                        <option value="1">Row 1 (&larr;)</option>
                        <option value="2">Row 2 (&rarr;)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Rating *</label>
                    <select wire:model="rating" class="select select-bordered select-sm w-full">
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Status *</label>
                    <select wire:model="status" class="select select-bordered select-sm w-full">
                        <option value="published">Published (Live)</option>
                        <option value="draft">Draft (Hidden)</option>
                    </select>
                </div>

                <x-input label="Sort Order" type="number" wire:model="sort_order" min="0" placeholder="0" />
            </div>

            <!-- Client Logo Selection -->
            <div class="space-y-3 p-3 bg-base-200/50 rounded-lg border border-base-300">
                <div class="text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Client Logo</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Pick Existing Client Logo</label>
                        <select wire:model="logo" class="select select-bordered select-sm w-full text-xs">
                            <option value="">-- None / Custom Initials --</option>
                            @foreach($this->availableClientLogos as $clientLogo)
                                <option value="{{ $clientLogo }}">{{ $clientLogo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Or Upload New Logo File</label>
                        <input type="file" wire:model="new_logo_upload" accept="image/*" class="file-input file-input-bordered file-input-sm w-full text-xs" />
                        <div wire:loading wire:target="new_logo_upload" class="text-xs text-primary mt-1">Uploading logo...</div>
                    </div>
                </div>

                @if($logo)
                    <div class="flex items-center gap-2 pt-1">
                        <span class="text-xs text-gray-500">Selected logo preview:</span>
                        <img src="{{ asset('images/clients/' . $logo) }}" alt="Preview" class="h-6 max-w-[100px] object-contain bg-white rounded p-0.5 border" />
                    </div>
                @endif
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('modalOpen', false)" />
            <x-button label="{{ $editingId ? 'Update Testimonial' : 'Save Testimonial' }}" class="btn-primary" wire:click="save" />
        </x-slot:actions>
    </x-modal>

    <!-- Delete Confirmation Modal -->
    <x-modal wire:model="deleteModalOpen" title="Confirm Deletion" class="max-w-md">
        <div class="space-y-2">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Are you sure you want to permanently delete the testimonial from:
            </p>
            <div class="p-3 bg-error/10 border border-error/20 rounded-lg text-error font-semibold text-sm">
                {{ $deletingAuthor }}
            </div>
            <p class="text-xs text-gray-400">This action cannot be undone.</p>
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('deleteModalOpen', false)" />
            <x-button label="Yes, Delete" class="btn-error text-white" wire:click="deleteTestimonial" />
        </x-slot:actions>
    </x-modal>
</div>
