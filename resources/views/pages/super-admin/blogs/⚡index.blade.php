<?php

use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('Blogs Management')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public string $statusFilter = 'all'; // 'all', 'published', 'draft', 'home', 'featured'
    public string $categoryFilter = 'all';
    public ?int $authorFilter = null;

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

    public function updatedAuthorFilter(): void
    {
        $this->resetPage();
    }

    public function resetAllFilters(): void
    {
        $this->statusFilter = 'all';
        $this->categoryFilter = 'all';
        $this->authorFilter = null;
        $this->search = '';
        $this->resetPage();
    }

    public function togglePublishStatus(int $id): void
    {
        $blog = Blog::findOrFail($id);
        /** @var User|null $currentUser */
        $currentUser = auth()->user();
        abort_unless($currentUser && $blog->canManage($currentUser), 403);

        $newStatus = $blog->status === 'published' ? 'draft' : 'published';
        $blog->status = $newStatus;

        if ($newStatus === 'published' && ! $blog->published_at) {
            $blog->published_at = now();
        }

        $blog->save();
        $this->success("Status updated to {$newStatus}.");
    }

    public function toggleHomeStatus(int $id): void
    {
        $blog = Blog::findOrFail($id);
        /** @var User|null $currentUser */
        $currentUser = auth()->user();
        abort_unless($currentUser && $blog->canManage($currentUser), 403);

        $blog->show_on_home = ! $blog->show_on_home;
        $blog->save();

        $msg = $blog->show_on_home ? 'Article will now appear on homepage.' : 'Article removed from homepage.';
        $this->success($msg);
    }

    public function deleteBlog(int $id): void
    {
        $blog = Blog::findOrFail($id);
        /** @var User|null $currentUser */
        $currentUser = auth()->user();
        abort_unless($currentUser && $blog->canManage($currentUser), 403, 'Unauthorized to delete this blog.');

        $title = $blog->title;
        $blog->delete();

        $this->success("Article '{$title}' deleted successfully.");
    }

    #[Computed]
    public function blogs()
    {
        /** @var User|null $currentUser */
        $currentUser = auth()->user();

        return Blog::query()
            ->with('author')
            ->when($currentUser, fn ($q) => $q->forUser($currentUser))
            ->when($this->search, fn ($q) => $q->search($this->search))
            ->when($this->categoryFilter !== 'all', fn ($q) => $q->where('category', $this->categoryFilter))
            ->when($this->statusFilter === 'published', fn ($q) => $q->where('status', 'published'))
            ->when($this->statusFilter === 'draft', fn ($q) => $q->where('status', 'draft'))
            ->when($this->statusFilter === 'home', fn ($q) => $q->where('show_on_home', true))
            ->when($this->statusFilter === 'featured', fn ($q) => $q->where('is_featured', true))
            ->when($this->authorFilter && $currentUser?->isSuperAdmin(), fn ($q) => $q->where('user_id', $this->authorFilter))
            ->latest('id')
            ->paginate(10);
    }

    #[Computed]
    public function stats(): array
    {
        /** @var User|null $currentUser */
        $currentUser = auth()->user();
        $baseQuery = Blog::query()->when($currentUser, fn ($q) => $q->forUser($currentUser));

        return [
            'total' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', 'published')->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),
            'home' => (clone $baseQuery)->where('show_on_home', true)->count(),
            'views' => (clone $baseQuery)->sum('views_count'),
        ];
    }

    #[Computed]
    public function categories(): array
    {
        return [
            'Solar Parks',
            'Rooftop EPC',
            'Policy & Regulations',
            'O&M Insights',
            'Clean Energy Financing',
            'Storage & Innovation',
        ];
    }

    #[Computed]
    public function authorsList()
    {
        /** @var User|null $currentUser */
        $currentUser = auth()->user();
        if (! $currentUser || ! $currentUser->isSuperAdmin()) {
            return collect();
        }

        return User::orderBy('name')->get();
    }
}; ?>

<div class="w-full space-y-5">
    <!-- Slim Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-base-content tracking-tight">
                {{ auth()->user()?->isSuperAdmin() ? 'Blogs & Articles' : 'My Articles' }}
            </h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Manage, draft, and publish solar insights and manage homepage features.
            </p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap sm:flex-nowrap">
            <div class="relative w-full sm:w-60">
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search articles..."
                    class="input input-sm input-bordered w-full text-xs rounded-xl pl-8 bg-base-100 dark:bg-zinc-900 shadow-xs"
                />
                <x-icon name="o-magnifying-glass" class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2" />
            </div>
            <a href="{{ route('guest.blogs.index') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm text-xs gap-1.5 text-gray-500 hover:text-base-content shrink-0">
                <x-icon name="o-arrow-top-right-on-square" class="w-4 h-4" />
                <span class="hidden md:inline">View Public Blog</span>
            </a>
            <a href="{{ route('blogs.create') }}" wire:navigate class="btn btn-sm btn-primary gap-1.5 shadow-sm font-semibold shrink-0">
                <x-icon name="o-plus" class="w-4 h-4" />
                <span>New Article</span>
            </a>
        </div>
    </div>

    <!-- Interactive Metric Strip (1st Div - Clickable Filters) -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <button
            type="button"
            wire:click="resetAllFilters"
            class="bg-base-100 dark:bg-zinc-900 p-3.5 rounded-2xl border text-left transition shadow-xs cursor-pointer {{ $statusFilter === 'all' && $categoryFilter === 'all' && ! $authorFilter && ! $search ? 'border-primary ring-1 ring-primary/30' : 'border-base-200 dark:border-zinc-800 hover:border-base-300' }} flex items-center gap-3"
            title="Show all articles and reset filters"
        >
            <div class="p-2 rounded-xl bg-primary/10 text-primary shrink-0">
                <x-icon name="o-document-text" class="w-4 h-4" />
            </div>
            <div class="min-w-0">
                <div class="text-[11px] text-gray-400 font-medium truncate">Total</div>
                <div class="text-lg font-extrabold text-base-content">{{ $this->stats['total'] }}</div>
            </div>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'published')"
            class="bg-base-100 dark:bg-zinc-900 p-3.5 rounded-2xl border text-left transition shadow-xs cursor-pointer {{ $statusFilter === 'published' ? 'border-emerald-500 ring-1 ring-emerald-500/30' : 'border-base-200 dark:border-zinc-800 hover:border-base-300' }} flex items-center gap-3"
        >
            <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-500 shrink-0">
                <x-icon name="o-check-circle" class="w-4 h-4" />
            </div>
            <div class="min-w-0">
                <div class="text-[11px] text-gray-400 font-medium truncate">Published</div>
                <div class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">{{ $this->stats['published'] }}</div>
            </div>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'draft')"
            class="bg-base-100 dark:bg-zinc-900 p-3.5 rounded-2xl border text-left transition shadow-xs cursor-pointer {{ $statusFilter === 'draft' ? 'border-amber-500 ring-1 ring-amber-500/30' : 'border-base-200 dark:border-zinc-800 hover:border-base-300' }} flex items-center gap-3"
        >
            <div class="p-2 rounded-xl bg-amber-500/10 text-amber-500 shrink-0">
                <x-icon name="o-pencil-square" class="w-4 h-4" />
            </div>
            <div class="min-w-0">
                <div class="text-[11px] text-gray-400 font-medium truncate">Drafts</div>
                <div class="text-lg font-extrabold text-amber-600 dark:text-amber-400">{{ $this->stats['draft'] }}</div>
            </div>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'home')"
            class="bg-base-100 dark:bg-zinc-900 p-3.5 rounded-2xl border text-left transition shadow-xs cursor-pointer {{ $statusFilter === 'home' ? 'border-warning ring-1 ring-warning/30' : 'border-base-200 dark:border-zinc-800 hover:border-base-300' }} flex items-center gap-3"
        >
            <div class="p-2 rounded-xl bg-orange-500/10 text-orange-500 shrink-0">
                <x-icon name="o-home" class="w-4 h-4" />
            </div>
            <div class="min-w-0">
                <div class="text-[11px] text-gray-400 font-medium truncate">Home Featured</div>
                <div class="text-lg font-extrabold text-orange-600 dark:text-orange-400">{{ $this->stats['home'] }}</div>
            </div>
        </button>

        <div class="bg-base-100 dark:bg-zinc-900 p-3.5 rounded-2xl border border-base-200 dark:border-zinc-800 shadow-xs flex items-center gap-3 col-span-2 sm:col-span-1">
            <div class="p-2 rounded-xl bg-blue-500/10 text-blue-500 shrink-0">
                <x-icon name="o-eye" class="w-4 h-4" />
            </div>
            <div class="min-w-0">
                <div class="text-[11px] text-gray-400 font-medium truncate">Total Views</div>
                <div class="text-lg font-extrabold text-blue-600 dark:text-blue-400 font-mono">{{ number_format($this->stats['views']) }}</div>
            </div>
        </div>
    </div>

    <!-- Clean Modern Articles Table with In-Header Dropdown Filters -->
    <div class="bg-base-100 dark:bg-zinc-900 rounded-2xl border border-base-200 dark:border-zinc-800 shadow-sm overflow-visible">
        <div class="overflow-x-auto overflow-y-visible">
            <table class="table w-full text-sm">
                <thead>
                    <tr class="bg-base-200/50 dark:bg-zinc-800/50 text-[11px] uppercase tracking-wider text-gray-400 border-b border-base-200 dark:border-zinc-800">
                        <!-- Article / Author Filter Header -->
                        <th class="py-3 px-4">
                            @if(auth()->user()?->isSuperAdmin() && count($this->authorsList) > 0)
                                <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block">
                                    <button
                                        type="button"
                                        @click="open = !open"
                                        class="flex items-center gap-1 cursor-pointer hover:text-base-content font-bold focus:outline-none"
                                    >
                                        <span>Article</span>
                                        <x-icon name="o-chevron-down" class="w-3 h-3 text-gray-400" />
                                        @if($authorFilter)
                                            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                        @endif
                                    </button>
                                    <div
                                        x-show="open"
                                        x-cloak
                                        x-transition
                                        class="absolute left-0 top-full mt-1 z-50 p-2 shadow-2xl bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl w-56 text-xs max-h-60 overflow-y-auto space-y-0.5"
                                    >
                                        <div class="px-2 py-1 text-[10px] uppercase font-bold text-gray-400">Filter Author</div>
                                        <button
                                            type="button"
                                            @click="open = false"
                                            wire:click="$set('authorFilter', null)"
                                            class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ ! $authorFilter ? 'active font-bold text-primary bg-primary/10' : 'text-base-content' }}"
                                        >
                                            All Authors
                                        </button>
                                        @foreach($this->authorsList as $author)
                                            <button
                                                type="button"
                                                @click="open = false"
                                                wire:click="$set('authorFilter', {{ $author->id }})"
                                                class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $authorFilter === $author->id ? 'active font-bold text-primary bg-primary/10' : 'text-base-content' }}"
                                            >
                                                {{ $author->name }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <span>Article</span>
                            @endif
                        </th>

                        <!-- Category Filter Header -->
                        <th class="py-3 px-4">
                            <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="flex items-center gap-1 cursor-pointer hover:text-base-content font-bold focus:outline-none"
                                >
                                    <span>Category</span>
                                    <x-icon name="o-chevron-down" class="w-3 h-3 text-gray-400" />
                                    @if($categoryFilter !== 'all')
                                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    @endif
                                </button>
                                <div
                                    x-show="open"
                                    x-cloak
                                    x-transition
                                    class="absolute left-0 top-full mt-1 z-50 p-2 shadow-2xl bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl w-56 text-xs space-y-0.5"
                                >
                                    <div class="px-2 py-1 text-[10px] uppercase font-bold text-gray-400">Filter Category</div>
                                    <button
                                        type="button"
                                        @click="open = false"
                                        wire:click="$set('categoryFilter', 'all')"
                                        class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $categoryFilter === 'all' ? 'active font-bold text-primary bg-primary/10' : 'text-base-content' }}"
                                    >
                                        All Categories
                                    </button>
                                    @foreach($this->categories as $cat)
                                        <button
                                            type="button"
                                            @click="open = false"
                                            wire:click="$set('categoryFilter', '{{ $cat }}')"
                                            class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $categoryFilter === $cat ? 'active font-bold text-primary bg-primary/10' : 'text-base-content' }}"
                                        >
                                            {{ $cat }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </th>

                        <!-- Tags Header -->
                        <th class="py-3 px-4">Tags</th>

                        <!-- Status Filter Header -->
                        <th class="py-3 px-4 text-center">
                            <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="flex items-center justify-center gap-1 cursor-pointer hover:text-base-content font-bold mx-auto focus:outline-none"
                                >
                                    <span>Status</span>
                                    <x-icon name="o-chevron-down" class="w-3 h-3 text-gray-400" />
                                    @if($statusFilter !== 'all')
                                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    @endif
                                </button>
                                <div
                                    x-show="open"
                                    x-cloak
                                    x-transition
                                    class="absolute right-0 top-full mt-1 z-50 p-2 shadow-2xl bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl w-48 text-xs space-y-0.5"
                                >
                                    <div class="px-2 py-1 text-[10px] uppercase font-bold text-gray-400">Filter Status</div>
                                    <button
                                        type="button"
                                        @click="open = false"
                                        wire:click="$set('statusFilter', 'all')"
                                        class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $statusFilter === 'all' ? 'active font-bold text-primary bg-primary/10' : 'text-base-content' }}"
                                    >
                                        All ({{ $this->stats['total'] }})
                                    </button>
                                    <button
                                        type="button"
                                        @click="open = false"
                                        wire:click="$set('statusFilter', 'published')"
                                        class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $statusFilter === 'published' ? 'active font-bold text-emerald-500 bg-emerald-500/10' : 'text-base-content' }}"
                                    >
                                        Published ({{ $this->stats['published'] }})
                                    </button>
                                    <button
                                        type="button"
                                        @click="open = false"
                                        wire:click="$set('statusFilter', 'draft')"
                                        class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $statusFilter === 'draft' ? 'active font-bold text-amber-500 bg-amber-500/10' : 'text-base-content' }}"
                                    >
                                        Drafts ({{ $this->stats['draft'] }})
                                    </button>
                                    <button
                                        type="button"
                                        @click="open = false"
                                        wire:click="$set('statusFilter', 'home')"
                                        class="w-full text-left px-3 py-1.5 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 transition {{ $statusFilter === 'home' ? 'active font-bold text-warning bg-warning/10' : 'text-base-content' }}"
                                    >
                                        🌟 Home ({{ $this->stats['home'] }})
                                    </button>
                                </div>
                            </div>
                        </th>

                        <!-- Views Header -->
                        <th class="py-3 px-4 text-right">Views</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200 dark:divide-zinc-800/60">
                    @forelse($this->blogs as $blog)
                        <tr class="hover:bg-base-200/40 dark:hover:bg-zinc-800/30 transition">
                            <!-- Article Info -->
                            <td class="py-3 px-4 max-w-sm">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('blogs.show', $blog->slug) }}" wire:navigate class="shrink-0">
                                        <img
                                            src="{{ $blog->featured_image_url }}"
                                            alt="{{ $blog->title }}"
                                            class="w-11 h-11 object-cover rounded-xl border border-base-200 dark:border-zinc-800 hover:opacity-90 transition"
                                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=200&q=80';"
                                        >
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('blogs.show', $blog->slug) }}" wire:navigate class="font-bold text-base-content hover:text-primary transition line-clamp-1 text-sm block">
                                            {{ $blog->title }}
                                        </a>
                                        <div class="text-[11px] text-gray-400 mt-0.5 truncate">
                                            {{ $blog->author?->name ?? 'System Author' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-lg bg-base-200 dark:bg-zinc-800 text-xs font-semibold text-gray-600 dark:text-gray-300">
                                    {{ $blog->category }}
                                </span>
                            </td>

                            <!-- Tags -->
                            <td class="py-3 px-4">
                                @if($blog->tags && count($blog->tags) > 0)
                                    <div class="flex flex-wrap items-center gap-1 max-w-xs">
                                        @foreach(array_slice($blog->tags, 0, 3) as $t)
                                            <span class="inline-block px-2 py-0.5 rounded-md bg-base-200/80 dark:bg-zinc-800 text-[10.5px] font-medium text-gray-500 dark:text-gray-400">
                                                #{{ $t }}
                                            </span>
                                        @endforeach
                                        @if(count($blog->tags) > 3)
                                            <span class="text-[10px] text-gray-400 font-mono">+{{ count($blog->tags) - 3 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>

                            <!-- Status Toggle -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    wire:click="togglePublishStatus({{ $blog->id }})"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold transition cursor-pointer
                                    @if($blog->status === 'published' && $blog->published_at && $blog->published_at->isFuture())
                                        bg-blue-500/15 text-blue-600 dark:text-blue-400 border border-blue-500/30 hover:bg-blue-500/25
                                    @elseif($blog->status === 'published')
                                        bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/25
                                    @elseif($blog->status === 'draft')
                                        bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30 hover:bg-amber-500/25
                                    @else
                                        bg-neutral/15 text-neutral-content border border-neutral/30 hover:bg-neutral/25
                                    @endif"
                                    title="Click to toggle publish status"
                                >
                                    @if($blog->status === 'published' && $blog->published_at && $blog->published_at->isFuture())
                                        <x-icon name="o-clock" class="w-3.5 h-3.5 shrink-0" />
                                        <span>{{ $blog->published_at->format('M d, Y') }}</span>
                                    @elseif($blog->status === 'published')
                                        <x-icon name="o-check-circle" class="w-3.5 h-3.5 shrink-0" />
                                        <span>{{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Published' }}</span>
                                    @elseif($blog->status === 'draft')
                                        <x-icon name="o-pencil-square" class="w-3.5 h-3.5 shrink-0" />
                                        <span>Draft</span>
                                    @else
                                        <x-icon name="o-archive-box" class="w-3.5 h-3.5 shrink-0" />
                                        <span>Archived</span>
                                    @endif
                                </button>
                            </td>

                            <!-- Views Count -->
                            <td class="py-3 px-4 text-right font-mono text-xs text-gray-400 whitespace-nowrap">
                                {{ number_format($blog->views_count) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                <x-icon name="o-document-text" class="w-10 h-10 mx-auto mb-2 text-gray-500 opacity-40" />
                                <p class="font-semibold text-sm text-base-content">No articles found</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    @if($search || $statusFilter !== 'all' || $categoryFilter !== 'all')
                                        No articles matched your filters. Try resetting filters.
                                    @else
                                        Start drafting your first solar article.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div>
        {{ $this->blogs->links() }}
    </div>
</div>
