<?php

use App\Models\Blog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.guest')] #[Title('Solar Insights & Clean Energy Intelligence - Niva Ecotech')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $category = 'all';

    #[Url]
    public string $tag = '';

    public function mount(): void
    {
        if (request()->has('search')) {
            $this->search = (string) request()->query('search');
        }
        if (request()->has('category')) {
            $this->category = (string) request()->query('category');
        }
        if (request()->has('tag')) {
            $this->tag = (string) request()->query('tag');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedTag(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->category = $category;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = 'all';
        $this->tag = '';
        $this->resetPage();
    }

    public function with(): array
    {
        $query = Blog::query()
            ->with(['author', 'media'])
            ->published();

        if ($this->search) {
            $query->search($this->search);
        }

        if ($this->category && $this->category !== 'all') {
            $query->where('category', $this->category);
        }

        if ($this->tag) {
            $query->whereJsonContains('tags', $this->tag);
        }

        $featuredBlog = null;
        if (! $this->search && (! $this->category || $this->category === 'all') && ! $this->tag) {
            $featuredBlog = Blog::query()
                ->with(['author', 'media'])
                ->published()
                ->featured()
                ->latest('published_at')
                ->first();
        }

        $blogs = (clone $query)
            ->when($featuredBlog, fn ($q) => $q->where('id', '!=', $featuredBlog->id))
            ->latest('published_at')
            ->paginate(9);

        $categories = [
            'All Topics' => 'all',
            'Solar Parks' => 'Solar Parks',
            'Rooftop EPC' => 'Rooftop EPC',
            'Policy & Regulations' => 'Policy & Regulations',
            'O&M Insights' => 'O&M Insights',
            'Clean Energy Financing' => 'Clean Energy Financing',
            'Storage & Innovation' => 'Storage & Innovation',
        ];

        $blogPreloadImages = [];
        if ($featuredBlog) {
            $blogPreloadImages[] = $featuredBlog->getFirstMediaUrl('cover') ?: $featuredBlog->featured_image_url;
        }
        foreach ($blogs as $b) {
            $url = $b->getFirstMediaUrl('cover') ?: $b->featured_image_url;
            if ($url) {
                $blogPreloadImages[] = $url;
            }
        }

        return [
            'description' => 'Expert articles, regulatory updates, engineering case studies, and clean energy insights from India\'s premier solar EPC and park development leaders.',
            'featuredBlog' => $featuredBlog,
            'blogs' => $blogs,
            'categories' => $categories,
            'activeCategory' => $this->category ?: 'all',
            'search' => $this->search,
            'tag' => $this->tag,
            'blogPreloadImages' => array_values(array_unique(array_filter($blogPreloadImages))),
        ];
    }
}; ?>

@push('preload')
    @if(!empty($blogPreloadImages))
        <link rel="preload" as="image" href="{{ $blogPreloadImages[0] }}" fetchpriority="high">
        <script>
            (function() {
                var bImages = @json($blogPreloadImages);
                bImages.forEach(function(src) {
                    var img = new Image();
                    img.decoding = 'async';
                    img.src = src;
                });
            })();
        </script>
    @endif
@endpush
<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">
            Solar Intelligence · Engineering Insights · Policy Updates
        </p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Clean Energy <em>Insights &amp; Articles.</em>
        </h1>
        <p class="lede" style="max-width: 720px; margin: 0 auto;">
            Deep-dive technical perspectives, commercial ROI analyses, and regulatory frameworks empowering India's ecological revolution.
        </p>
    </div>
</section>

<!-- Main Blogs Section -->
<section class="light" style="background: var(--paper); padding: 50px 0 90px;">
    <div class="wrap">

        <!-- Featured Spotlight Post (if available) -->
        @if($featuredBlog)
            <div data-aos="fade-up" style="margin-bottom: 50px;">
                <div style="background: var(--deep); border-radius: 20px; overflow: hidden; border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.25); display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
                    <!-- Image -->
                    <div style="position: relative; min-height: 280px; overflow: hidden;">
                        <img
                            src="{{ $featuredBlog->featured_image_url }}"
                            alt="{{ $featuredBlog->title }}"
                            style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                            onmouseover="this.style.transform='scale(1.05)'"
                            onmouseout="this.style.transform='scale(1)'"
                            loading="eager"
                            decoding="async"
                            fetchpriority="high"
                        >
                        <div style="position: absolute; top: 18px; left: 18px; background: var(--brand-gradient); color: var(--ink); padding: 5px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                            🌟 Spotlight Feature
                        </div>
                    </div>

                    <!-- Content -->
                    <div style="padding: clamp(24px, 4vw, 40px); display: flex; flex-direction: column; justify-content: center; color: var(--white);">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                            <span style="background: rgba(246,167,83,0.15); color: var(--amber-soft); border: 1px solid rgba(246,167,83,0.3); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                {{ $featuredBlog->category }}
                            </span>
                            <span style="color: rgba(247,245,238,0.6); font-size: 12px; font-family: var(--font-mono);">
                                {{ $featuredBlog->reading_time }} min read • {{ $featuredBlog->published_at?->format('M d, Y') }}
                            </span>
                        </div>

                        <h2 style="font-size: clamp(22px, 2.5vw, 30px); margin-bottom: 14px; line-height: 1.3; color: var(--white); font-family: var(--font-display);">
                            <a href="{{ route('guest.blogs.show', $featuredBlog->slug) }}" wire:navigate style="color: inherit; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--amber-soft)'" onmouseout="this.style.color='var(--white)'">
                                {{ $featuredBlog->title }}
                            </a>
                        </h2>

                        <p style="color: rgba(247,245,238,0.75); font-size: 14.5px; line-height: 1.6; margin-bottom: 22px;">
                            {{ $featuredBlog->excerpt ?: Str::limit(strip_tags($featuredBlog->content), 180) }}
                        </p>

                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: gap-3;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--amber-soft); color: var(--ink); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">
                                    {{ strtoupper(substr($featuredBlog->author?->name ?? 'N', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 600; color: var(--white);">{{ $featuredBlog->author?->name ?? 'Niva Ecotech Desk' }}</div>
                                    <div style="font-size: 11px; color: rgba(247,245,238,0.6);">Clean Energy Analyst</div>
                                </div>
                            </div>

                            <a href="{{ route('guest.blogs.show', $featuredBlog->slug) }}" wire:navigate class="btn btn-primary" style="padding: 10px 20px; font-size: 13px; border-radius: 8px;">
                                Read Article &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Filter Bar & Search -->
        <div style="margin-bottom: 36px; background: var(--white); padding: 18px 24px; border-radius: 16px; border: 1px solid var(--line-light); box-shadow: 0 4px 16px -4px rgba(10,22,20,0.05); display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
                <!-- Category Pills -->
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach($categories as $label => $val)
                        <a
                            href="{{ route('guest.blogs.index', array_merge(request()->except(['category', 'page']), $val === 'all' ? [] : ['category' => $val])) }}" wire:navigate
                            style="padding: 6px 14px; border-radius: 20px; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: all 0.2s; {{ $activeCategory === $val ? 'background: var(--deep); color: var(--amber-soft); border: 1px solid var(--deep);' : 'background: rgba(10,22,20,0.04); color: var(--ink); border: 1px solid transparent;' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Search Form -->
                <form action="{{ route('guest.blogs.index') }}" method="GET" style="display: flex; align-items: center; gap: 8px; min-width: 260px; max-width: 360px; width: 100%;">
                    @if($activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    <div style="position: relative; width: 100%;">
                        <input
                            type="search"
                            name="search"
                            wire:model.live.debounce.300ms="search"
                            value="{{ $search }}"
                            placeholder="Search solar insights..."
                            style="width: 100%; padding: 8px 14px 8px 34px; border-radius: 8px; border: 1px solid var(--line-light); background: var(--paper); font-size: 13px; color: var(--ink); outline: none;"
                        >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: rgba(10,22,20,0.45);">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    @if($search)
                        <a href="{{ route('guest.blogs.index', request()->except(['search', 'page'])) }}" wire:navigate style="font-size: 12px; color: var(--copper); text-decoration: underline; white-space: nowrap;">Clear</a>
                    @endif
                </form>
            </div>

            @if($search || $tag || $activeCategory !== 'all')
                <div style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: rgba(10,22,20,0.7); padding-top: 10px; border-top: 1px solid var(--line-light);">
                    <span>Active Filters:</span>
                    @if($activeCategory !== 'all')
                        <span style="background: rgba(238,117,50,0.12); color: var(--copper); padding: 2px 8px; border-radius: 4px; font-weight: 600;">Category: {{ $activeCategory }}</span>
                    @endif
                    @if($search)
                        <span style="background: rgba(238,117,50,0.12); color: var(--copper); padding: 2px 8px; border-radius: 4px; font-weight: 600;">Query: "{{ $search }}"</span>
                    @endif
                    @if($tag)
                        <span style="background: rgba(238,117,50,0.12); color: var(--copper); padding: 2px 8px; border-radius: 4px; font-weight: 600;">Tag: #{{ $tag }}</span>
                    @endif
                    <a href="{{ route('guest.blogs.index') }}" wire:navigate style="margin-left: auto; color: var(--copper); font-weight: 600; text-decoration: none;">Reset All</a>
                </div>
            @endif
        </div>

        <!-- 3-Column Articles Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 28px; margin-bottom: 50px;">
            @forelse($blogs as $blog)
                <article
                    data-aos="fade-up"
                    style="background: var(--white); border-radius: 16px; overflow: hidden; border: 1px solid var(--line-light); box-shadow: 0 4px 16px -4px rgba(10,22,20,0.06); display: flex; flex-direction: column; transition: transform 0.3s ease, box-shadow 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 32px -8px rgba(10,22,20,0.12)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px -4px rgba(10,22,20,0.06)'"
                >
                    <!-- Card Image -->
                    <a href="{{ route('guest.blogs.show', $blog->slug) }}" wire:navigate style="display: block; position: relative; height: 200px; overflow: hidden;">
                        @if($blog->getFirstMedia('cover'))
                            {{ $blog->getFirstMedia('cover')->img()->attributes([
                                'alt' => $blog->title,
                                'style' => 'width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;',
                                'loading' => 'eager',
                                'decoding' => 'async',
                                'fetchpriority' => 'high',
                                'onmouseover' => "this.style.transform='scale(1.08)'",
                                'onmouseout' => "this.style.transform='scale(1)'",
                            ]) }}
                        @else
                            <img
                                src="{{ $blog->featured_image_url }}"
                                alt="{{ $blog->title }}"
                                style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;"
                                onmouseover="this.style.transform='scale(1.08)'"
                                onmouseout="this.style.transform='scale(1)'"
                                loading="eager"
                                decoding="async"
                            >
                        @endif
                        <div style="position: absolute; top: 12px; left: 12px; background: rgba(14,38,35,0.85); backdrop-filter: blur(4px); color: var(--amber-soft); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; border: 1px solid var(--line-dark);">
                            {{ $blog->category }}
                        </div>
                        @if($blog->show_on_home)
                            <div style="position: absolute; top: 12px; right: 12px; background: var(--brand-gradient); color: var(--ink); padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: 700; font-family: var(--font-mono);">
                                HOME
                            </div>
                        @endif
                    </a>

                    <!-- Card Body -->
                    <div style="padding: 24px; display: flex; flex-direction: column; flex: 1;">
                        <!-- Date & Read Time -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 12px; font-family: var(--font-mono); color: rgba(10,22,20,0.6);">
                            <span>{{ $blog->published_at?->format('M d, Y') ?? 'Recent' }}</span>
                            <span>{{ $blog->reading_time }} min read</span>
                        </div>

                        <!-- Title -->
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.35; color: var(--ink); font-family: var(--font-display);">
                            <a href="{{ route('guest.blogs.show', $blog->slug) }}" wire:navigate style="color: inherit; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--copper)'" onmouseout="this.style.color='var(--ink)'">
                                {{ $blog->title }}
                            </a>
                        </h3>

                        <!-- Excerpt -->
                        <p style="font-size: 13.5px; line-height: 1.6; color: rgba(10,22,20,0.72); margin-bottom: 18px; flex: 1;">
                            {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 120) }}
                        </p>

                        <!-- Footer -->
                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 14px; border-top: 1px solid var(--line-light);">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 26px; height: 26px; border-radius: 50%; background: var(--deep); color: var(--amber-soft); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 10px;">
                                    {{ strtoupper(substr($blog->author?->name ?? 'N', 0, 1)) }}
                                </div>
                                <span style="font-size: 12px; font-weight: 600; color: var(--ink);">{{ $blog->author?->name ?? 'Niva Team' }}</span>
                            </div>

                            <a href="{{ route('guest.blogs.show', $blog->slug) }}" wire:navigate style="font-size: 12.5px; font-weight: 700; color: var(--copper); text-decoration: none; display: flex; align-items: center; gap: 4px; transition: transform 0.2s;" onmouseover="this.style.transform='translateX(3px)'" onmouseout="this.style.transform='translateX(0)'">
                                Read <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: var(--white); border-radius: 16px; border: 1px solid var(--line-light);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width: 48px; height: 48px; margin: 0 auto 14px; color: rgba(10,22,20,0.35);">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--ink); margin-bottom: 6px;">No articles found</h3>
                    <p style="font-size: 13.5px; color: rgba(10,22,20,0.65); max-width: 420px; margin: 0 auto 18px;">
                        No published articles matched your search or category filter. Try clearing your filters.
                    </p>
                    <a href="{{ route('guest.blogs.index') }}" wire:navigate class="btn btn-primary" style="padding: 8px 18px; font-size: 13px;">View All Articles</a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div style="margin-top: 40px;">
            {{ $blogs->links('components.guest.pagination') }}
        </div>

        <!-- Newsletter CTA Banner -->
        <div data-aos="fade-up" style="margin-top: 60px; background: var(--deep); color: var(--white); border-radius: 20px; padding: clamp(30px, 5vw, 50px); border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.3); text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50px; right: -50px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(238,117,50,0.2) 0%, transparent 70%); border-radius: 50%;"></div>
            <p class="eyebrow" style="color:var(--amber-soft); justify-content: center; margin-bottom: 10px;">Stay Informed</p>
            <h2 style="font-size: clamp(24px, 3.5vw, 36px); margin-bottom: 12px; color: var(--white);">
                Empower Your Energy Strategy With <em>Solar Intelligence</em>
            </h2>
            <p style="max-width: 600px; margin: 0 auto 24px; color: rgba(247,245,238,0.75); font-size: 14.5px; line-height: 1.6;">
                Subscribe to receive monthly briefings on renewable energy policies, grid parity analyses, and turnkey EPC engineering insights.
            </p>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; max-width: 480px; margin: 0 auto;">
                <input type="email" placeholder="Enter your business email" style="flex: 1; min-width: 220px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--line-dark); background: rgba(247,245,238,0.08); color: var(--white); font-size: 13.5px; outline: none;">
                <x-guest.button :href="route('guest.contact')" wire:navigate size="md">Subscribe</x-guest.button>
            </div>
        </div>

    </div>
</section>
</div>

