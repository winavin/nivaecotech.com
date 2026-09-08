<?php

use App\Models\Blog;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('View Article')] class extends Component {
    use Toast;

    public Blog $blog;

    public function mount(string $slug): void
    {
        $this->blog = Blog::with('author')->where('slug', $slug)->firstOrFail();

        /** @var User $currentUser */
        $currentUser = auth()->user();
        abort_unless($this->blog->canManage($currentUser), 403, 'Unauthorized to view details of this article.');
    }

    public function toggleHomeStatus(): void
    {
        /** @var User $currentUser */
        $currentUser = auth()->user();
        abort_unless($this->blog->canManage($currentUser), 403);

        $this->blog->show_on_home = ! $this->blog->show_on_home;
        $this->blog->save();

        if ($this->blog->show_on_home) {
            $this->success('Article is now displayed on the Home Page.');
        } else {
            $this->info('Article removed from the Home Page.');
        }
    }

    public function togglePublishStatus(): void
    {
        /** @var User $currentUser */
        $currentUser = auth()->user();
        abort_unless($this->blog->canManage($currentUser), 403);

        $newStatus = $this->blog->status === 'published' ? 'draft' : 'published';
        $this->blog->status = $newStatus;

        if ($newStatus === 'published' && ! $this->blog->published_at) {
            $this->blog->published_at = now();
        }

        $this->blog->save();
        $this->success("Status changed to {$newStatus}.");
    }

    public function deleteBlog(): void
    {
        /** @var User $currentUser */
        $currentUser = auth()->user();
        abort_unless($this->blog->canManage($currentUser), 403);

        $this->blog->delete();
        $this->success('Article deleted successfully.');
        $this->redirectRoute('blogs.index', navigate: true);
    }
}; ?>

<div class="w-full space-y-6 max-w-5xl mx-auto">
    <div class="flex items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('blogs.index') }}" wire:navigate class="hover:underline flex items-center gap-1">
                    <x-icon name="o-arrow-left" class="w-3.5 h-3.5" /> Back to Blogs
                </a>
                <span>/</span>
                <span>{{ $blog->category }}</span>
            </div>
            <h1 class="text-2xl font-bold text-base-content">{{ $blog->title }}</h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('blogs.edit', $blog->slug) }}" wire:navigate class="btn btn-sm btn-primary gap-1.5 shadow-sm font-semibold">
                <x-icon name="o-pencil-square" class="w-4 h-4" />
                <span>Edit Article</span>
            </a>
            <a href="{{ route('guest.blogs.show', $blog->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline gap-1.5 text-xs">
                <x-icon name="o-arrow-top-right-on-square" class="w-4 h-4" />
                <span>Public View</span>
            </a>
            <x-button
                label="{{ $blog->status === 'published' ? 'Unpublish' : 'Publish' }}"
                icon="o-arrow-path"
                class="btn-sm {{ $blog->status === 'published' ? 'btn-warning' : 'btn-success text-white' }}"
                wire:click="togglePublishStatus"
            />
        </div>
    </div>

    <!-- Metadata Banner -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="text-xs text-gray-500">Status</div>
            <div class="mt-1">
                <span class="badge {{ $blog->status === 'published' ? 'badge-success text-white' : 'badge-warning text-black' }}">
                    {{ ucfirst($blog->status) }}
                </span>
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="text-xs text-gray-500">Home Page Feature</div>
            <div class="mt-1">
                <button type="button" wire:click="toggleHomeStatus" class="btn btn-xs {{ $blog->show_on_home ? 'btn-warning' : 'btn-ghost border border-base-300' }}">
                    {{ $blog->show_on_home ? '🌟 Featured on Home' : 'Not on Home' }}
                </button>
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="text-xs text-gray-500">Total Views</div>
            <div class="mt-1 text-lg font-bold text-primary font-mono">
                {{ number_format($blog->views_count) }}
            </div>
        </x-card>

        <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="text-xs text-gray-500">Reading Time</div>
            <div class="mt-1 text-lg font-bold">
                {{ $blog->reading_time }} min
            </div>
        </x-card>
    </div>

    <!-- Article Content Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        @if($blog->getFirstMedia('cover'))
            <div class="mb-6 rounded-xl overflow-hidden max-h-80 w-full border border-base-300">
                {{ $blog->getFirstMedia('cover')->img()->attributes(['alt' => $blog->title, 'class' => 'w-full h-full object-cover']) }}
            </div>
        @elseif($blog->featured_image_url)
            <div class="mb-6 rounded-xl overflow-hidden max-h-80 w-full border border-base-300">
                <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="flex items-center gap-4 border-b border-base-200 pb-4 mb-6">
            <div class="flex items-center gap-2.5">
                <div class="avatar placeholder">
                    <div class="bg-neutral text-neutral-content rounded-full w-9 h-9 text-xs">
                        <span>{{ strtoupper(substr($blog->author?->name ?? 'A', 0, 1)) }}</span>
                    </div>
                </div>
                <div>
                    <div class="text-sm font-semibold">{{ $blog->author?->name ?? 'Niva Team' }}</div>
                    <div class="text-xs text-gray-500">{{ $blog->author?->email }}</div>
                </div>
            </div>

            <div class="ml-auto text-xs text-gray-400">
                Published on {{ $blog->published_at ? $blog->published_at->format('F d, Y') : 'Draft' }}
            </div>
        </div>

        @if($blog->excerpt)
            <div class="p-4 bg-base-200/50 rounded-lg text-sm italic text-gray-600 dark:text-gray-300 mb-6 border-l-4 border-primary">
                {{ $blog->excerpt }}
            </div>
        @endif

        <div class="prose dark:prose-invert max-w-none text-base-content leading-relaxed">
            {!! $blog->parsed_content !!}
        </div>

        @if($blog->tags && count($blog->tags) > 0)
            <div class="flex flex-wrap gap-2 pt-6 mt-6 border-t border-base-200">
                @foreach($blog->tags as $tag)
                    <span class="badge badge-neutral badge-sm">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </x-card>
</div>
