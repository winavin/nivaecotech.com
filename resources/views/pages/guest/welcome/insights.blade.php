<?php

use App\Models\Blog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component {
    /**
     * @return array{homeBlogs: Collection<int, Blog>}
     */
    public function with(): array
    {
        return [
            'homeBlogs' => Blog::query()
                ->with(['author', 'media'])
                ->published()
                ->showOnHome()
                ->latest('published_at')
                ->take(3)
                ->get(),
        ];
    }
}; ?>

<div>
  @if($homeBlogs->isNotEmpty())
  <section id="insights" class="light" style="background:var(--paper-2);padding:80px 0;">
    <div class="wrap">
      <div class="section-head reveal" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:40px;">
        <div>
          <p class="eyebrow">Intelligence &amp; Case Studies</p>
          <h2>Latest Solar Insights.</h2>
          <p>Market trends, engineering perspectives, and regulatory updates from our solar specialists.</p>
        </div>
        <a href="{{ route('guest.blogs.index') }}" wire:navigate class="btn btn-ghost" style="color:var(--deep);border-color:var(--line-light);">
          View All Articles &rarr;
        </a>
      </div>

      <div class="blog-home-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:24px;">
        @foreach($homeBlogs as $hBlog)
          <article class="reveal" style="background:var(--white);border-radius:16px;overflow:hidden;border:1px solid var(--line-light);display:flex;flex-direction:column;box-shadow:0 4px 16px -4px rgba(10,22,20,0.06);transition:transform .3s ease, box-shadow .3s ease;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 32px -8px rgba(10,22,20,0.12)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px -4px rgba(10,22,20,0.06)'">
            <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" wire:navigate style="display:block;height:190px;overflow:hidden;position:relative;">
              @if($hBlog->getFirstMedia('cover'))
                {{ $hBlog->getFirstMedia('cover')->img()->attributes([
                    'alt' => $hBlog->title,
                    'style' => 'width:100%;height:100%;object-fit:cover;transition:transform .5s ease;',
                    'loading' => 'eager',
                    'decoding' => 'async',
                    'fetchpriority' => 'high',
                    'onmouseover' => "this.style.transform='scale(1.08)'",
                    'onmouseout' => "this.style.transform='scale(1)'",
                ]) }}
              @else
                <img src="{{ $hBlog->featured_image_url }}" alt="{{ $hBlog->title }}" style="width:100%;height:100%;object-fit:cover;transition:transform .5s ease;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" loading="eager" decoding="async">
              @endif
              <div style="position:absolute;top:12px;left:12px;background:rgba(14,38,35,0.85);backdrop-filter:blur(4px);color:var(--amber-soft);padding:3px 10px;border-radius:6px;font-size:11px;font-weight:600;">
                {{ $hBlog->category }}
              </div>
            </a>
            <div style="padding:22px;display:flex;flex-direction:column;flex:1;">
              <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:12px;font-family:var(--font-mono);color:rgba(10,22,20,0.6);">
                <span>{{ $hBlog->published_at?->format('M d, Y') }}</span>
                <span>{{ $hBlog->reading_time }} min read</span>
              </div>
              <h3 style="font-size:17px;font-weight:700;margin-bottom:10px;line-height:1.35;color:var(--ink);font-family:var(--font-display);">
                <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" wire:navigate style="color:inherit;text-decoration:none;">
                  {{ $hBlog->title }}
                </a>
              </h3>
              <p style="font-size:13px;line-height:1.6;color:rgba(10,22,20,0.7);margin-bottom:16px;flex:1;">
                {{ $hBlog->excerpt ?: Str::limit(strip_tags($hBlog->content), 100) }}
              </p>
              <div style="padding-top:12px;border-top:1px solid var(--line-light);display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:12px;font-weight:600;color:var(--ink);">{{ $hBlog->author?->name ?? 'Niva Team' }}</span>
                <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" wire:navigate style="font-size:12px;font-weight:700;color:var(--copper);text-decoration:none;">
                  Read &rarr;
                </a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>

    <!-- Component Preloader for Blog Covers -->
    <script>
      (function() {
        var blogImgs = [
          @foreach($homeBlogs as $hBlog)
            @if($hBlog->getFirstMediaUrl('cover'))
              "{{ $hBlog->getFirstMediaUrl('cover') }}",
            @elseif($hBlog->featured_image_url)
              "{{ $hBlog->featured_image_url }}",
            @endif
          @endforeach
        ];
        blogImgs.forEach(function(src) {
          if (src) {
            var img = new Image();
            img.decoding = 'async';
            img.src = src;
          }
        });
      })();
    </script>
  </section>
  @endif
</div>
