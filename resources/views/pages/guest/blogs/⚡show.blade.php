<?php

use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.guest')] class extends Component {
    public Blog $blog;

    public function mount(Blog $blog): void
    {
        $this->blog = $blog->loadMissing(['author', 'media']);

        // Check view permissions: published post is public; drafts only viewable by author or super admin
        if (! $this->blog->isPubliclyViewable()) {
            /** @var User|null $user */
            $user = auth()->user();
            abort_unless($user && $this->blog->canManage($user), 404);
        } else {
            $this->blog->recordView();
        }
    }

    public function with(): array
    {
        $relatedBlogs = Blog::query()
            ->with(['author', 'media'])
            ->published()
            ->where('id', '!=', $this->blog->id)
            ->where(function ($q) {
                $q->where('category', $this->blog->category)
                    ->orWhere('is_featured', true);
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        $blogPreloadImages = [];
        $coverUrl = $this->blog->getFirstMediaUrl('cover') ?: $this->blog->featured_image_url;
        if ($coverUrl) {
            $blogPreloadImages[] = $coverUrl;
        }
        foreach ($relatedBlogs as $rel) {
            $url = $rel->getFirstMediaUrl('cover') ?: $rel->featured_image_url;
            if ($url) {
                $blogPreloadImages[] = $url;
            }
        }

        return [
            'title' => ($this->blog->meta_title ?: $this->blog->title) . ' - Niva Ecotech',
            'description' => $this->blog->meta_description ?: ($this->blog->excerpt ?: Str::limit(strip_tags($this->blog->content), 150)),
            'relatedBlogs' => $relatedBlogs,
            'blogPreloadImages' => array_values(array_unique(array_filter($blogPreloadImages))),
        ];
    }
}; ?>


<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 40px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; max-width: 900px; margin: 0 auto; text-align: center;">

        <!-- Breadcrumbs -->
        <nav style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft); margin-bottom: 20px; flex-wrap: wrap;">
            <a href="{{ route('home') }}" wire:navigate style="color: inherit; text-decoration: none;">Home</a>
            <span>/</span>
            <a href="{{ route('guest.blogs.index') }}" wire:navigate style="color: inherit; text-decoration: none;">Blogs</a>
            <span>/</span>
            <a href="{{ route('guest.blogs.index', ['category' => $blog->category]) }}" wire:navigate style="color: inherit; text-decoration: none;">{{ $blog->category }}</a>
        </nav>

        <!-- Category & Read Time Badges -->
        <div style="display: inline-flex; align-items: center; gap: 10px; margin-bottom: 16px; background: rgba(246,167,83,0.12); padding: 5px 16px; border-radius: 20px; border: 1px solid var(--line-dark);">
            <span style="color: var(--amber-soft); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $blog->category }}
            </span>
            <span style="color: rgba(247,245,238,0.5); font-size: 11px;">â€¢</span>
            <span style="color: rgba(247,245,238,0.8); font-size: 12px; font-family: var(--font-mono);">
                {{ $blog->reading_time }} Min Read
            </span>
        </div>

        <h1 style="font-size: clamp(28px, 4vw, 46px); line-height: 1.25; margin-bottom: 20px; color: var(--white); font-family: var(--font-display);">
            {{ $blog->title }}
        </h1>

        <!-- Author & Date Header -->
        <div style="display: flex; align-items: center; justify-content: center; gap: 16px; margin-top: 24px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--amber-soft); color: var(--ink); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                    {{ strtoupper(substr($blog->author?->name ?? 'N', 0, 1)) }}
                </div>
                <div style="text-align: left;">
                    <div style="font-size: 13.5px; font-weight: 600; color: var(--white);">{{ $blog->author?->name ?? 'Niva Ecotech Desk' }}</div>
                    <div style="font-size: 11.5px; color: rgba(247,245,238,0.65);">{{ $blog->published_at ? $blog->published_at->format('F d, Y') : 'Draft Preview' }}</div>
                </div>
            </div>

            @if(auth()->check() && $blog->canManage(auth()->user()))
                <a
                    href="{{ route('blogs.edit', $blog->slug) }}" wire:navigate
                    style="display: inline-flex; align-items: center; gap: 6px; background: var(--amber); color: var(--ink); font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 20px; text-decoration: none; box-shadow: 0 4px 12px rgba(238,117,50,0.3); transition: transform 0.2s;"
                    onmouseover="this.style.transform='scale(1.04)'"
                    onmouseout="this.style.transform='scale(1)'"
                >
                    âœï¸ Edit Article
                </a>
            @endif

            @if($blog->status === 'draft')
                <span style="background: rgba(238,117,50,0.25); color: var(--amber-soft); border: 1px solid var(--amber); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                    ðŸ”’ Draft Preview
                </span>
            @endif
        </div>
    </div>
</section>

<!-- Main Article Content Section -->
<section class="light" style="background: var(--paper); padding: 50px 0 90px;">
    <div class="wrap" style="max-width: 860px; margin: 0 auto;">

        <!-- Featured Image -->
        @if($blog->getFirstMedia('cover'))
            <div data-aos="fade-up" style="margin-bottom: 40px; border-radius: 18px; overflow: hidden; border: 1px solid var(--line-light); box-shadow: 0 16px 36px -12px rgba(10,22,20,0.12); max-height: 480px;">
                {{ $blog->getFirstMedia('cover')->img()->attributes([
                    'alt' => $blog->title,
                    'style' => 'width: 100%; height: 100%; object-fit: cover; display: block;',
                    'loading' => 'eager',
                ]) }}
            </div>
        @elseif($blog->featured_image_url)
            <div data-aos="fade-up" style="margin-bottom: 40px; border-radius: 18px; overflow: hidden; border: 1px solid var(--line-light); box-shadow: 0 16px 36px -12px rgba(10,22,20,0.12); max-height: 480px;">
                <img
                    src="{{ $blog->featured_image_url }}"
                    alt="{{ $blog->title }}"
                    style="width: 100%; height: 100%; object-fit: cover; display: block;"
                >
            </div>
        @endif

        <!-- Excerpt Highlight Callout -->
        @if($blog->excerpt)
            <div data-aos="fade-up" style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 22px 26px; margin-bottom: 36px; box-shadow: 0 4px 16px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                <p style="margin: 0; font-size: 16px; line-height: 1.6; font-style: italic; color: var(--deep); font-weight: 500;">
                    "{{ $blog->excerpt }}"
                </p>
            </div>
        @endif

        <!-- Article Content Body -->
        <article data-aos="fade-up" class="blog-prose" style="font-size: 16px; line-height: 1.75; color: var(--ink);">
            {!! $blog->parsed_content !!}
        </article>

        <!-- Tags Row -->
        @if($blog->tags && count($blog->tags) > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin: 40px 0 28px; padding-top: 24px; border-top: 1px solid var(--line-light);">
                <span style="font-size: 13px; font-weight: 600; color: rgba(10,22,20,0.6); align-self: center; margin-right: 6px;">Related Tags:</span>
                @foreach($blog->tags as $tag)
                    <a
                        href="{{ route('guest.blogs.index', ['tag' => $tag]) }}" wire:navigate
                        style="background: var(--white); color: var(--copper); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; border: 1px solid var(--line-light); transition: all 0.2s;"
                        onmouseover="this.style.background='var(--deep)'; this.style.color='var(--amber-soft)'"
                        onmouseout="this.style.background='var(--white)'; this.style.color='var(--copper)'"
                    >
                        #{{ $tag }}
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Social Share Bar -->
        <div style="background: var(--white); padding: 18px 24px; border-radius: 14px; border: 1px solid var(--line-light); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 40px;">
            <div style="font-size: 13.5px; font-weight: 600; color: var(--ink);">
                Share this solar insight:
            </div>
            <div style="display: flex; align-items: center; gap: 10px;" x-data="{ copied: false }">
                <!-- WhatsApp -->
                <a
                    href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' - ' . url()->current()) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="padding: 6px 12px; background: #25D366; color: #fff; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px;"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width: 14px; height: 14px;"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                    WhatsApp
                </a>

                <!-- LinkedIn -->
                <a
                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="padding: 6px 12px; background: #0A66C2; color: #fff; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px;"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width: 14px; height: 14px;"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    LinkedIn
                </a>

                <!-- Twitter / X -->
                <a
                    href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="padding: 6px 12px; background: #000; color: #fff; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px;"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width: 14px; height: 14px;"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    Post
                </a>

                <!-- Copy Link Button -->
                <button
                    type="button"
                    @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2500)"
                    style="padding: 6px 12px; background: var(--paper); color: var(--ink); border: 1px solid var(--line-light); border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px;"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    <span x-text="copied ? 'Copied!' : 'Copy Link'">Copy Link</span>
                </button>
            </div>
        </div>

        <!-- Author Bio Card -->
        <div data-aos="fade-up" style="background: var(--white); border-radius: 16px; padding: 28px; border: 1px solid var(--line-light); display: flex; gap: 20px; align-items: center; margin-bottom: 60px; box-shadow: 0 4px 16px -4px rgba(10,22,20,0.06);">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--deep); color: var(--amber-soft); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 22px; shrink-0; box-shadow: 0 6px 16px rgba(14,38,35,0.2);">
                {{ strtoupper(substr($blog->author?->name ?? 'N', 0, 1)) }}
            </div>
            <div>
                <div style="font-size: 11px; font-family: var(--font-mono); color: var(--copper); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                    Article Author
                </div>
                <h4 style="font-size: 18px; margin-bottom: 4px; color: var(--ink);">{{ $blog->author?->name ?? 'Niva Ecotech Engineering Team' }}</h4>
                <p style="font-size: 13px; line-height: 1.5; color: rgba(10,22,20,0.7); margin: 0;">
                    Committed to advancing India's ecological revolution through engineering excellence, high-yield solar park development, and industrial rooftop EPC.
                </p>
            </div>
        </div>

        <!-- Related Articles Section -->
        @if(count($relatedBlogs) > 0)
            <div style="margin-top: 60px; padding-top: 40px; border-top: 1px solid var(--line-light);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px;">
                    <div>
                        <p class="eyebrow" style="margin-bottom: 4px;">Continue Reading</p>
                        <h3 style="font-size: 24px; color: var(--ink); margin: 0;">Related Insights</h3>
                    </div>
                    <a href="{{ route('guest.blogs.index') }}" wire:navigate style="font-size: 13px; font-weight: 700; color: var(--copper); text-decoration: none;">View All &rarr;</a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    @foreach($relatedBlogs as $rel)
                        <div style="background: var(--white); border-radius: 12px; overflow: hidden; border: 1px solid var(--line-light); display: flex; flex-direction: column; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <a href="{{ route('guest.blogs.show', $rel->slug) }}" wire:navigate style="height: 140px; overflow: hidden; display: block;">
                                <img src="{{ $rel->featured_image_url }}" alt="{{ $rel->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                            <div style="padding: 16px; display: flex; flex-direction: column; flex: 1;">
                                <span style="font-size: 11px; font-weight: 600; color: var(--copper); margin-bottom: 6px;">{{ $rel->category }}</span>
                                <h4 style="font-size: 14.5px; font-weight: 700; margin-bottom: 8px; line-height: 1.35; color: var(--ink); flex: 1;">
                                    <a href="{{ route('guest.blogs.show', $rel->slug) }}" wire:navigate style="color: inherit; text-decoration: none;">
                                        {{ $rel->title }}
                                    </a>
                                </h4>
                                <div style="font-size: 11.5px; font-family: var(--font-mono); color: rgba(10,22,20,0.5);">
                                    {{ $rel->published_at?->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Consultation CTA Section -->
        <div data-aos="fade-up" style="margin-top: 60px; background: var(--deep); color: var(--white); border-radius: 20px; padding: 40px; border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.3); text-align: center;">
            <p class="eyebrow" style="color:var(--amber-soft); justify-content: center; margin-bottom: 8px;">Partner With Niva</p>
            <h3 style="font-size: 26px; margin-bottom: 12px; color: var(--white);">
                Ready to optimize your solar investments?
            </h3>
            <p style="max-width: 540px; margin: 0 auto 22px; color: rgba(247,245,238,0.75); font-size: 14px; line-height: 1.6;">
                Consult directly with our solar engineering leadership for feasibility, turnkey EPC, O&amp;M audits, or open access park development.
            </p>
            <x-guest.button :href="route('guest.contact')" wire:navigate size="md">Book a Consultation &rarr;</x-guest.button>
        </div>

    </div>
</section>

@push('styles')
<style>
.blog-prose h2 {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 700;
    color: var(--ink);
    margin: 36px 0 16px;
    line-height: 1.3;
}
.blog-prose h3 {
    font-family: var(--font-display);
    font-size: 19px;
    font-weight: 700;
    color: var(--ink);
    margin: 28px 0 12px;
    line-height: 1.35;
}
.blog-prose h4 {
    font-family: var(--font-display);
    font-size: 17px;
    font-weight: 700;
    color: var(--ink);
    margin: 24px 0 10px;
    line-height: 1.35;
}
.blog-prose h5 {
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    margin: 20px 0 8px;
    line-height: 1.4;
}
.blog-prose p {
    margin-bottom: 20px;
}
.blog-prose ul, .blog-prose ol {
    margin: 16px 0 24px 20px;
    padding-left: 10px;
}
.blog-prose li {
    margin-bottom: 8px;
}
.blog-prose strong {
    color: var(--deep);
    font-weight: 700;
}
.blog-prose blockquote {
    background: var(--white);
    border-left: 4px solid var(--amber);
    padding: 16px 20px;
    margin: 28px 0;
    font-style: italic;
    color: var(--deep);
    border-radius: 0 8px 8px 0;
    box-shadow: 0 4px 12px -4px rgba(10,22,20,0.06);
}
.blog-prose hr {
    border: none;
    border-top: 1px solid var(--line-light);
    margin: 36px 0;
}
.blog-prose table {
    width: 100%;
    border-collapse: collapse;
    margin: 28px 0;
    font-size: 14px;
    background: var(--white);
    border-radius: 10px;
    border: 1px solid var(--line-light);
    box-shadow: 0 4px 12px -4px rgba(10,22,20,0.06);
    overflow: hidden;
}
.blog-prose th {
    background: rgba(14,38,35,0.06);
    color: var(--deep);
    font-weight: 700;
    text-align: left;
    padding: 12px 16px;
    border-bottom: 2px solid var(--line-light);
}
.blog-prose td {
    padding: 11px 16px;
    border-bottom: 1px solid var(--line-light);
    color: var(--ink);
}
.blog-prose tr:last-child td {
    border-bottom: none;
}
.blog-prose tr:nth-child(even) td {
    background: rgba(10,22,20,0.015);
}
.blog-prose code {
    background: rgba(14,38,35,0.06);
    color: var(--copper);
    padding: 2px 6px;
    border-radius: 4px;
    font-family: var(--font-mono);
    font-size: 13px;
}
.blog-prose a {
    color: var(--copper);
    text-decoration: underline;
    font-weight: 600;
}
@media (max-width: 768px) {
    .blog-prose table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
}
</style>
@endpush
</div>

