<?php

namespace App\Models;

use Database\Factories\BlogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property string $slug
 * @property string $category
 * @property string|null $excerpt
 * @property string $content
 * @property string|null $featured_image
 * @property string $status
 * @property bool $is_featured
 * @property bool $show_on_home
 * @property array<string>|null $tags
 * @property int $reading_time
 * @property int $views_count
 * @property Carbon|null $published_at
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $author
 */
class Blog extends Model implements HasMedia
{
    /** @use HasFactory<BlogFactory> */
    use HasFactory, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'is_featured',
        'show_on_home',
        'tags',
        'reading_time',
        'views_count',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_featured' => 'boolean',
            'show_on_home' => 'boolean',
            'published_at' => 'datetime',
            'reading_time' => 'integer',
            'views_count' => 'integer',
        ];
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the user who authored this blog post.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope query to only published blog posts.
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope query to featured blog posts.
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope query to blog posts configured to show on the homepage.
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopeShowOnHome(Builder $query): Builder
    {
        return $query->where('show_on_home', true);
    }

    /**
     * Scope query for a specific user (Super Admin sees all, others see own).
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->isSuperAdmin()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    /**
     * Scope search query across title, excerpt, category, tags, and content.
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($search) {
            $subQuery->where('title', 'like', '%'.$search.'%')
                ->orWhere('excerpt', 'like', '%'.$search.'%')
                ->orWhere('category', 'like', '%'.$search.'%')
                ->orWhere('content', 'like', '%'.$search.'%');
        });
    }

    /**
     * Scope query by category.
     *
     * @param  Builder<Blog>  $query
     * @return Builder<Blog>
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'all') {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Check if a given user can manage (edit/delete) this blog post.
     */
    public function canManage(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $this->user_id === $user->id;
    }

    /**
     * Check if the blog post is publicly viewable.
     */
    public function isPubliclyViewable(): bool
    {
        return $this->status === 'published' && $this->published_at !== null && $this->published_at->isPast();
    }

    /**
     * Increment views count safely.
     */
    public function recordView(): void
    {
        $this->increment('views_count');
    }

    /**
     * Calculate reading time in minutes based on content.
     */
    public static function estimateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));

        return max(1, (int) ceil($wordCount / 200));
    }

    /**
     * Register media collections for the blog.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile()
            ->withResponsiveImages();
    }

    /**
     * Get the cover media instance if one exists.
     */
    public function getCoverMediaAttribute(): ?Media
    {
        return $this->getFirstMedia('cover');
    }

    /**
     * Get the parsed HTML content from Markdown.
     */
    public function getParsedContentAttribute(): string
    {
        return Str::markdown($this->content ?? '');
    }

    /**
     * Get featured image URL with fallback.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        $mediaUrl = $this->getFirstMediaUrl('cover');
        if ($mediaUrl) {
            return $mediaUrl;
        }

        if ($this->featured_image && filter_var($this->featured_image, FILTER_VALIDATE_URL)) {
            return $this->featured_image;
        }

        if ($this->featured_image && file_exists(public_path($this->featured_image))) {
            return asset($this->featured_image);
        }

        // Curated solar fallback images
        $fallbacks = [
            'https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1508873696983-2df5293cb32b?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1466611653911-95081537e5b7?auto=format&fit=crop&w=1200&q=80',
        ];

        return $fallbacks[$this->id % count($fallbacks)];
    }
}
