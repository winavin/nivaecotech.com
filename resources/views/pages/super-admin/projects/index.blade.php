<?php

use App\Models\ClientBusiness;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;

new #[Title('Projects & Portfolio Management')] class extends Component {
    use Toast, WithFileUploads, WithPagination;

    public string $search = '';
    public string $statusFilter = 'all'; // 'all', 'published', 'draft'
    public string $categoryFilter = 'all'; // 'all', 'solar_park', 'rooftop'
    public int $perPage = 15;

    // Form Modal State
    public bool $modalOpen = false;
    public ?int $editingId = null;

    public ?int $client_business_id = null;
    public string $name = '';
    public string $client_name = '';
    public string $system_type = 'solar_park'; // 'solar_park', 'rooftop', 'ground_mounted'
    public string $execution_type = 'Open Access'; // 'Open Access', 'Utility Scale', 'Captive', 'C&I Rooftops'
    public string $location = '';
    public ?float $capacity_kwp = null;
    public string $capacity_display = '';
    public string $unit = 'MW';
    public string $publish_status = 'published'; // 'published', 'draft'
    public bool $is_featured = false;
    public int $sort_order = 0;
    public string $description = '';

    // File Uploads
    public $new_logo = null;
    public $new_images = [];
    public ?string $existingLogoUrl = null;
    /** @var array<int, array{id: int, url: string, name: string}> */
    public array $existingGallery = [];

    // Delete confirmation state
    public bool $deleteModalOpen = false;
    public ?int $deletingId = null;
    public string $deletingName = '';

    public function mount(): void
    {
        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && $user->isAdmin(), 403, 'Unauthorized access. Only administrators can manage projects.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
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
        $project = Project::findOrFail($id);

        $this->editingId = $project->id;
        $this->client_business_id = $project->client_business_id;
        $this->name = $project->name;
        $this->client_name = $project->client_name;
        $this->system_type = $project->system_type;
        $this->execution_type = $project->execution_type ?? 'Open Access';
        $this->location = $project->location;
        $this->capacity_kwp = (float) $project->capacity_kwp;
        $this->capacity_display = $project->capacity_display ?? '';
        $this->unit = $project->unit ?? 'MW';
        $this->publish_status = $project->publish_status;
        $this->is_featured = (bool) $project->is_featured;
        $this->sort_order = (int) $project->sort_order;
        $this->description = $project->description ?? '';

        $this->existingLogoUrl = $project->logo_url;
        $this->loadExistingGallery($project);

        $this->modalOpen = true;
    }

    private function loadExistingGallery(Project $project): void
    {
        $this->existingGallery = $project->getMedia('images')->map(function (Media $media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->file_name,
            ];
        })->toArray();
    }

    public function save(): void
    {
        $this->validate([
            'client_business_id' => 'nullable|exists:client_businesses,id',
            'name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'system_type' => 'required|string|in:solar_park,rooftop,ground_mounted,floating,hybrid',
            'execution_type' => 'nullable|string|max:100',
            'location' => 'required|string|max:255',
            'capacity_kwp' => 'required|numeric|min:0',
            'capacity_display' => 'nullable|string|max:50',
            'unit' => 'required|string|max:20',
            'publish_status' => 'required|in:published,draft',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'description' => 'nullable|string',
            'new_logo' => 'nullable|image|max:3072',
            'new_images.*' => 'nullable|image|max:10240',
        ]);

        $isEdit = ! is_null($this->editingId);

        if ($isEdit) {
            $project = Project::findOrFail($this->editingId);
        } else {
            $codePrefix = $this->system_type === 'rooftop' ? 'PRJ-ROOF-' : 'PRJ-PARK-';
            $code = $codePrefix.strtoupper(Str::random(5));
            $project = new Project();
            $project->code = $code;
            $project->type = 'capex';
            $project->status = 'completed';
        }

        $project->client_business_id = $this->client_business_id;
        $project->name = $this->name;
        $project->slug = Str::slug($this->name.'-'.$this->system_type);
        $project->client_name = $this->client_name;
        $project->system_type = $this->system_type;
        $project->execution_type = $this->execution_type ?: ($this->system_type === 'rooftop' ? 'C&I Rooftops' : 'Open Access');
        $project->location = $this->location;
        $project->capacity_kwp = $this->capacity_kwp;
        $project->capacity_display = $this->capacity_display ?: ($this->capacity_kwp.' '.$this->unit);
        $project->unit = $this->unit;
        $project->publish_status = $this->publish_status;
        $project->is_featured = $this->is_featured;
        $project->sort_order = $this->sort_order;
        $project->description = $this->description;
        $project->save();

        $responsiveGenerator = app(ResponsiveImageGenerator::class);

        // Upload new client logo if provided
        if ($this->new_logo) {
            $project->clearMediaCollection('logo');
            $project->addMedia($this->new_logo->getRealPath())
                ->usingFileName($this->new_logo->getClientOriginalName())
                ->toMediaCollection('logo');
        }

        // Upload multiple project gallery images if provided
        if (! empty($this->new_images)) {
            foreach ($this->new_images as $image) {
                $media = $project->addMedia($image->getRealPath())
                    ->usingFileName($image->getClientOriginalName())
                    ->withResponsiveImages()
                    ->toMediaCollection('images');

                $responsiveGenerator->generateResponsiveImages($media);
            }
        }

        $this->modalOpen = false;
        $this->resetForm();
        $this->success($isEdit ? 'Project updated successfully.' : 'Project created successfully.');
    }

    public function togglePublishStatus(int $id): void
    {
        $project = Project::findOrFail($id);
        $project->publish_status = ($project->publish_status === 'published') ? 'draft' : 'published';
        $project->save();

        $statusMsg = $project->isPublished() ? 'published' : 'saved as draft';
        $this->success("Project '{$project->name}' is now {$statusMsg}.");
    }

    public function toggleFeaturedStatus(int $id): void
    {
        $project = Project::findOrFail($id);
        $project->is_featured = ! $project->is_featured;
        $project->save();

        $msg = $project->is_featured ? 'featured on homepage' : 'removed from featured';
        $this->success("Project '{$project->name}' {$msg}.");
    }

    public function deleteMediaImage(int $mediaId): void
    {
        $media = Media::find($mediaId);
        if ($media && $this->editingId && (int) $media->model_id === (int) $this->editingId) {
            $media->delete();
            $project = Project::findOrFail($this->editingId);
            $this->loadExistingGallery($project);
            $this->success('Gallery image removed.');
        }
    }

    public function confirmDelete(int $id): void
    {
        $project = Project::findOrFail($id);
        $this->deletingId = $project->id;
        $this->deletingName = $project->name;
        $this->deleteModalOpen = true;
    }

    public function deleteProject(): void
    {
        if (! $this->deletingId) {
            return;
        }

        $project = Project::findOrFail($this->deletingId);
        $name = $project->name;
        $project->clearMediaCollection('images');
        $project->clearMediaCollection('logo');
        $project->delete();

        $this->deleteModalOpen = false;
        $this->deletingId = null;
        $this->deletingName = '';
        $this->success("Project '{$name}' deleted permanently.");
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->client_business_id = null;
        $this->name = '';
        $this->client_name = '';
        $this->system_type = 'solar_park';
        $this->execution_type = 'Open Access';
        $this->location = '';
        $this->capacity_kwp = null;
        $this->capacity_display = '';
        $this->unit = 'MW';
        $this->publish_status = 'published';
        $this->is_featured = false;
        $this->sort_order = 0;
        $this->description = '';
        $this->new_logo = null;
        $this->new_images = [];
        $this->existingLogoUrl = null;
        $this->existingGallery = [];
        $this->resetValidation();
    }

    public function updatedClientBusinessId(?int $id): void
    {
        if ($id && ($client = ClientBusiness::find($id))) {
            if (empty($this->client_name) || $this->client_name === '') {
                $this->client_name = $client->name;
            }
            if (empty($this->name) || $this->name === '') {
                $this->name = $client->name;
            }
            if ($client->getFirstMediaUrl('logo')) {
                $this->existingLogoUrl = $client->getFirstMediaUrl('logo');
            }
        }
    }

    #[Computed]
    public function clientBusinesses()
    {
        return ClientBusiness::orderBy('name')->get();
    }

    #[Computed]
    public function projects()
    {
        return Project::query()
            ->with('media')
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('client_name', 'like', '%'.$this->search.'%')
                        ->orWhere('location', 'like', '%'.$this->search.'%')
                        ->orWhere('capacity_display', 'like', '%'.$this->search.'%')
                        ->orWhere('code', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($q) {
                $q->where('publish_status', $this->statusFilter);
            })
            ->when($this->categoryFilter !== 'all', function ($q) {
                if ($this->categoryFilter === 'solar_park') {
                    $q->whereIn('system_type', ['solar_park', 'ground_mounted']);
                } else {
                    $q->where('system_type', $this->categoryFilter);
                }
            })
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);
    }

    #[Computed]
    public function totalCount(): int
    {
        return Project::count();
    }

    #[Computed]
    public function publishedCount(): int
    {
        return Project::where('publish_status', 'published')->count();
    }

    #[Computed]
    public function draftCount(): int
    {
        return Project::where('publish_status', 'draft')->count();
    }

    #[Computed]
    public function solarParksCount(): int
    {
        return Project::whereIn('system_type', ['solar_park', 'ground_mounted'])->count();
    }

    #[Computed]
    public function rooftopCount(): int
    {
        return Project::where('system_type', 'rooftop')->count();
    }
}; ?>

<div>
    <!-- Header Section -->
    <x-header title="Solar Projects & Portfolio" subtitle="Manage utility-scale solar parks, rooftop installations, gallery images, draft/published status, and featured showcase." separator>
        <x-slot:actions>
            <x-button label="Add Project" icon="o-plus" class="btn-primary" wire:click="openCreateModal" />
        </x-slot:actions>
    </x-header>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="card bg-base-100 dark:bg-zinc-800/80 p-4 border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Projects</div>
            <div class="text-2xl font-black text-primary mt-1">{{ $this->totalCount }}</div>
        </div>
        <div class="card bg-base-100 dark:bg-zinc-800/80 p-4 border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
            <div class="text-xs font-semibold text-success uppercase tracking-wider flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 rounded-full bg-success"></span> Published
            </div>
            <div class="text-2xl font-black text-success mt-1">{{ $this->publishedCount }}</div>
        </div>
        <div class="card bg-base-100 dark:bg-zinc-800/80 p-4 border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
            <div class="text-xs font-semibold text-warning uppercase tracking-wider flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 rounded-full bg-warning"></span> Draft State
            </div>
            <div class="text-2xl font-black text-warning mt-1">{{ $this->draftCount }}</div>
        </div>
        <div class="card bg-base-100 dark:bg-zinc-800/80 p-4 border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
            <div class="text-xs font-semibold text-info uppercase tracking-wider">Solar Parks</div>
            <div class="text-2xl font-black text-info mt-1">{{ $this->solarParksCount }}</div>
        </div>
        <div class="card bg-base-100 dark:bg-zinc-800/80 p-4 border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
            <div class="text-xs font-semibold text-purple-500 uppercase tracking-wider">Rooftop Solar</div>
            <div class="text-2xl font-black text-purple-500 mt-1">{{ $this->rooftopCount }}</div>
        </div>
    </div>

    <!-- Filters & Table Card -->
    <x-card class="border border-base-200 dark:border-zinc-700 shadow-sm rounded-xl">
        <div class="flex flex-col md:flex-row gap-4 justify-between items-center mb-6">
            <div class="w-full md:w-80">
                <x-input placeholder="Search title, client, location..." wire:model.live.debounce.300ms="search" icon="o-magnifying-glass" clearable />
            </div>
            <div class="flex flex-wrap gap-3 w-full md:w-auto items-center">
                <x-select 
                    wire:model.live="categoryFilter" 
                    :options="[
                        ['id' => 'all', 'name' => 'All Categories'],
                        ['id' => 'solar_park', 'name' => 'Solar Parks'],
                        ['id' => 'rooftop', 'name' => 'Rooftop Installations']
                    ]" 
                    class="select-sm"
                />
                <x-select 
                    wire:model.live="statusFilter" 
                    :options="[
                        ['id' => 'all', 'name' => 'All Statuses'],
                        ['id' => 'published', 'name' => 'Published Only'],
                        ['id' => 'draft', 'name' => 'Drafts Only']
                    ]" 
                    class="select-sm"
                />
            </div>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr class="border-b border-base-200 dark:border-zinc-700 text-xs text-gray-500 uppercase">
                        <th>Image / Gallery</th>
                        <th>Project &amp; Client</th>
                        <th>Category &amp; Type</th>
                        <th>Location</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200 dark:divide-zinc-700/50">
                    @forelse($this->projects as $item)
                        <tr class="hover:bg-base-200/40 transition">
                            <!-- Image / Gallery -->
                            <td class="w-24">
                                <div class="relative w-16 h-12 rounded-lg overflow-hidden border border-base-300 dark:border-zinc-700 bg-base-200">
                                    <img src="{{ $item->featured_image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                    @if($item->media->where('collection_name', 'images')->count() > 1)
                                        <span class="absolute bottom-0 right-0 bg-black/75 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-tl">
                                            +{{ $item->media->where('collection_name', 'images')->count() }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Project & Client -->
                            <td>
                                <div class="font-bold text-base flex items-center gap-2">
                                    {{ $item->name }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-2">
                                    @if($item->logo_url)
                                        <img src="{{ $item->logo_url }}" alt="Logo" class="w-4 h-4 object-contain inline-block rounded">
                                    @endif
                                    <span>{{ $item->client_name }}</span>
                                    <span class="opacity-50">&middot;</span>
                                    <span class="font-mono text-[11px] opacity-60">{{ $item->code }}</span>
                                </div>
                            </td>

                            <!-- Category & Type -->
                            <td>
                                @if(in_array($item->system_type, ['solar_park', 'ground_mounted']))
                                    <x-badge value="Solar Park" class="badge-info badge-sm font-semibold" />
                                @else
                                    <x-badge value="Rooftop" class="badge-secondary badge-sm font-semibold" />
                                @endif
                                @if($item->execution_type)
                                    <div class="text-[11px] text-gray-500 mt-1 font-medium">{{ $item->execution_type }}</div>
                                @endif
                            </td>

                            <!-- Location -->
                            <td class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $item->location }}
                                </div>
                            </td>

                            <!-- Capacity -->
                            <td>
                                <div class="font-bold text-sm text-primary font-mono">
                                    {{ $item->formatted_capacity }}
                                </div>
                            </td>

                            <!-- Status Badge & Toggle -->
                            <td>
                                @if($item->isPublished())
                                    <button wire:click="togglePublishStatus({{ $item->id }})" class="cursor-pointer group" title="Click to unpublish (draft)">
                                        <x-badge value="Published" class="badge-success badge-sm font-bold text-white group-hover:opacity-80" />
                                    </button>
                                @else
                                    <button wire:click="togglePublishStatus({{ $item->id }})" class="cursor-pointer group" title="Click to publish">
                                        <x-badge value="Draft" class="badge-warning badge-sm font-bold group-hover:opacity-80" />
                                    </button>
                                @endif
                            </td>

                            <!-- Featured on Home -->
                            <td>
                                <button wire:click="toggleFeaturedStatus({{ $item->id }})" class="btn btn-ghost btn-xs {{ $item->is_featured ? 'text-amber-500' : 'text-gray-400' }}" title="{{ $item->is_featured ? 'Featured on homepage' : 'Not featured' }}">
                                    <x-icon name="{{ $item->is_featured ? 's-star' : 'o-star' }}" class="w-4 h-4" />
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="text-right whitespace-nowrap">
                                <x-button icon="o-pencil" class="btn-ghost btn-xs text-primary" wire:click="openEditModal({{ $item->id }})" tooltip="Edit Project" />
                                <x-button icon="o-trash" class="btn-ghost btn-xs text-error" wire:click="confirmDelete({{ $item->id }})" tooltip="Delete Project" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-500">
                                <x-icon name="o-briefcase" class="w-12 h-12 mx-auto mb-3 opacity-30" />
                                <p class="text-base font-semibold">No projects found</p>
                                <p class="text-xs text-gray-400 mt-1">Try adjusting search filters or add a new project.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $this->projects->links() }}
        </div>
    </x-card>

    <!-- Create / Edit Modal -->
    <x-modal wire:model="modalOpen" title="{{ $editingId ? 'Edit Solar Project' : 'Add New Solar Project' }}" class="max-w-3xl" separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Client Business Link -->
            <div class="md:col-span-2">
                <x-select 
                    label="Linked Client Business (CRM)" 
                    wire:model.live="client_business_id" 
                    :options="$this->clientBusinesses" 
                    placeholder="-- Select a registered client business (or leave blank) --"
                    option-value="id"
                    option-label="name"
                />
            </div>

            <!-- Project Name -->
            <x-input label="Project / Plant Title *" wire:model="name" placeholder="e.g. ARMEE, Menon Pistons" required />

            <!-- Client Name -->
            <x-input label="Client / Enterprise Name *" wire:model="client_name" placeholder="e.g. ArmEE Solar Pvt Ltd" required />

            <!-- System Type (Category) -->
            <x-select 
                label="Installation Category *" 
                wire:model="system_type" 
                :options="[
                    ['id' => 'solar_park', 'name' => 'Utility-Scale Solar Park'],
                    ['id' => 'rooftop', 'name' => 'Commercial & Industrial Rooftop'],
                    ['id' => 'ground_mounted', 'name' => 'Ground Mounted Installation'],
                    ['id' => 'hybrid', 'name' => 'Hybrid Solar + Storage']
                ]" 
                required 
            />

            <!-- Execution Type -->
            <x-input label="Execution / Contract Type" wire:model="execution_type" placeholder="e.g. Open Access, Utility Scale, C&I Rooftops" />

            <!-- Location -->
            <x-input label="Site Location *" wire:model="location" placeholder="e.g. Dhule, Maharashtra" required />

            <!-- Capacity kWp & Display -->
            <div class="grid grid-cols-2 gap-2">
                <x-input label="Capacity (kWp) *" type="number" step="0.01" wire:model="capacity_kwp" placeholder="e.g. 4000" required />
                <x-input label="Capacity Display Text" wire:model="capacity_display" placeholder="e.g. 4.00 MW" />
            </div>

            <!-- Publish Status -->
            <x-select 
                label="Publication Status *" 
                wire:model="publish_status" 
                :options="[
                    ['id' => 'published', 'name' => 'Published (Live on Website)'],
                    ['id' => 'draft', 'name' => 'Draft (Hidden from Website)']
                ]" 
                required 
            />

            <!-- Sort Order & Featured -->
            <div class="flex items-center gap-4 pt-2">
                <div class="w-1/2">
                    <x-input label="Sort Order" type="number" wire:model="sort_order" />
                </div>
                <div class="w-1/2 pt-5">
                    <x-toggle label="Featured on Home" wire:model="is_featured" />
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="mt-4">
            <x-textarea label="Project Overview / Description" wire:model="description" rows="3" placeholder="Commissioning highlights, engineering details, PR yield, tariff reduction..." />
        </div>

        <!-- Client Logo Upload -->
        <div class="mt-4 p-4 bg-base-200/50 dark:bg-zinc-800 rounded-xl border border-base-200 dark:border-zinc-700">
            <div class="font-bold text-sm mb-2">Client Brand Logo</div>
            <div class="flex items-center gap-4">
                @if($new_logo)
                    <img src="{{ $new_logo->temporaryUrl() }}" alt="Preview" class="w-14 h-14 object-contain rounded border bg-white p-1">
                @elseif($existingLogoUrl)
                    <img src="{{ $existingLogoUrl }}" alt="Current Logo" class="w-14 h-14 object-contain rounded border bg-white p-1">
                @endif
                <div class="flex-1">
                    <x-file wire:model="new_logo" label="Upload Logo (PNG, JPG, SVG)" accept="image/png,image/jpeg,image/svg+xml" />
                </div>
            </div>
        </div>

        <!-- Multiple Images Gallery Upload -->
        <div class="mt-4 p-4 bg-base-200/50 dark:bg-zinc-800 rounded-xl border border-base-200 dark:border-zinc-700">
            <div class="flex justify-between items-center mb-2">
                <div class="font-bold text-sm">Project Gallery Images (Multiple with Responsive Variants)</div>
                <span class="text-xs text-gray-500">Spatie Media Library</span>
            </div>

            <!-- Existing Gallery Images -->
            @if(! empty($existingGallery))
                <div class="mb-4">
                    <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Current Images in Gallery:</div>
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2">
                        @foreach($existingGallery as $gItem)
                            <div class="relative group rounded-lg overflow-hidden border border-base-300 aspect-video bg-base-300">
                                <img src="{{ $gItem['url'] }}" alt="{{ $gItem['name'] }}" class="w-full h-full object-cover">
                                <button 
                                    type="button" 
                                    wire:click="deleteMediaImage({{ $gItem['id'] }})" 
                                    wire:confirm="Remove this image from project gallery?"
                                    class="absolute top-1 right-1 bg-error text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition shadow"
                                    title="Delete Image"
                                >
                                    <x-icon name="o-trash" class="w-3 h-3" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- New Images Upload -->
            <x-file wire:model="new_images" label="Add New Gallery Photos (Multiple Allowed)" multiple accept="image/png,image/jpeg,image/webp" />

            @if(! empty($new_images))
                <div class="mt-3">
                    <div class="text-xs font-semibold text-success uppercase tracking-wider mb-1.5">Selected New Photos to Upload:</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($new_images as $newImg)
                            <div class="w-14 h-14 rounded overflow-hidden border border-success">
                                <img src="{{ $newImg->temporaryUrl() }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.modalOpen = false" />
            <x-button label="{{ $editingId ? 'Update Project' : 'Save Project' }}" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-modal>

    <!-- Delete Confirmation Modal -->
    <x-modal wire:model="deleteModalOpen" title="Confirm Permanent Deletion" class="max-w-md">
        <div class="py-2">
            <p class="text-sm">
                Are you sure you want to permanently delete project <strong class="text-error">{{ $deletingName }}</strong>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                This will delete the project record and all responsive gallery media files from storage.
            </p>
        </div>
        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.deleteModalOpen = false" />
            <x-button label="Yes, Delete" class="btn-error text-white" wire:click="deleteProject" spinner="deleteProject" />
        </x-slot:actions>
    </x-modal>
</div>
