<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Modules\Chat\Models\ChatRoom;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia;

    public const TYPES = [
        'capex' => 'Capital Expenditure',
        'opex' => 'Operational Expenditure',
        'maintenance' => 'Operations & Maintenance',
    ];

    public const SYSTEM_TYPES = [
        'rooftop' => 'Rooftop Solar',
        'ground_mounted' => 'Ground Mounted',
        'solar_park' => 'Solar Park',
        'floating' => 'Floating Solar',
        'hybrid' => 'Hybrid Solar',
    ];

    public const STATUSES = [
        'planning' => 'Planning',
        'in_progress' => 'In Progress',
        'on_hold' => 'On Hold',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public const PUBLISH_STATUSES = [
        'published' => 'Published',
        'draft' => 'Draft',
    ];

    protected $fillable = [
        'client_business_id',
        'code',
        'name',
        'slug',
        'type',
        'system_type',
        'execution_type',
        'client_name',
        'location',
        'capacity_kwp',
        'capacity_display',
        'unit',
        'budget',
        'contract_value',
        'status',
        'publish_status',
        'is_featured',
        'sort_order',
        'start_date',
        'target_completion_date',
        'description',
        'client_logo',
        'banner_image',
        'department_id',
        'project_manager_id',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    protected function casts(): array
    {
        return [
            'capacity_kwp' => 'decimal:2',
            'budget' => 'decimal:2',
            'contract_value' => 'decimal:2',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'start_date' => 'date',
            'target_completion_date' => 'date',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->withResponsiveImages();

        $this->addMediaCollection('logo')
            ->singleFile();
    }

    public function clientBusiness(): BelongsTo
    {
        return $this->belongsTo(ClientBusiness::class, 'client_business_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    /**
     * Get teams attached to this project with their active date ranges.
     *
     * @return BelongsToMany<Team, $this>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'project_team')
            ->withPivot(['id', 'start_date', 'end_date'])
            ->withTimestamps();
    }

    public function pipelines(): BelongsToMany
    {
        return $this->belongsToMany(Pipeline::class, 'project_pipeline')
            ->withTimestamps();
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Scope query to only published projects.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publish_status', 'published');
    }

    /**
     * Scope query to only draft projects.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('publish_status', 'draft');
    }

    /**
     * Scope query to solar park installations (utility scale and ground mounted).
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeSolarParks(Builder $query): Builder
    {
        return $query->whereIn('system_type', ['solar_park', 'ground_mounted']);
    }

    /**
     * Scope query to rooftop installations.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeRooftop(Builder $query): Builder
    {
        return $query->where('system_type', 'rooftop');
    }

    /**
     * Scope query to featured projects (shown on homepage).
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope query to ordered projects.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isPublished(): bool
    {
        return $this->publish_status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->publish_status === 'draft';
    }

    public function getFormattedCapacityAttribute(): string
    {
        if (! empty($this->capacity_display)) {
            return str_replace(['MWh', 'MWp', 'mwh', 'mwp'], 'MW', $this->capacity_display);
        }

        if ($this->capacity_kwp >= 1000) {
            return number_format($this->capacity_kwp / 1000, 2).' MW';
        }

        return number_format($this->capacity_kwp, 0).' kWp';
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function getSystemTypeLabelAttribute(): string
    {
        return self::SYSTEM_TYPES[$this->system_type] ?? ucfirst($this->system_type);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getPublishStatusLabelAttribute(): string
    {
        return self::PUBLISH_STATUSES[$this->publish_status] ?? ucfirst($this->publish_status);
    }

    /**
     * Get associated chat room for project.
     *
     * @return HasOne<ChatRoom, $this>
     */
    public function chatRoom(): HasOne
    {
        return $this->hasOne(ChatRoom::class);
    }

    /**
     * Get featured project image URL with fallback to banner_image or asset images.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        $mediaUrl = $this->getFirstMediaUrl('images');
        if (! empty($mediaUrl)) {
            return $mediaUrl;
        }

        if (! empty($this->banner_image)) {
            if (Str::startsWith($this->banner_image, ['http://', 'https://'])) {
                return $this->banner_image;
            }
            if (file_exists(public_path('images/'.$this->banner_image))) {
                return asset('images/'.$this->banner_image);
            }
            if (file_exists(public_path($this->banner_image))) {
                return asset($this->banner_image);
            }
        }

        return asset('images/portfolio/solar-park-1.jpg');
    }

    /**
     * Get client logo URL with fallback.
     */
    public function getLogoUrlAttribute(): ?string
    {
        $clientLogo = $this->clientBusiness?->getFirstMediaUrl('logo');
        if (! empty($clientLogo)) {
            return $clientLogo;
        }

        $mediaUrl = $this->getFirstMediaUrl('logo');
        if (! empty($mediaUrl)) {
            return $mediaUrl;
        }

        if (empty($this->client_logo)) {
            return null;
        }

        if (Str::startsWith($this->client_logo, ['http://', 'https://'])) {
            return $this->client_logo;
        }

        if (file_exists(public_path('images/clients/'.$this->client_logo))) {
            return asset('images/clients/'.$this->client_logo);
        }

        if (file_exists(public_path('storage/'.$this->client_logo))) {
            return asset('storage/'.$this->client_logo);
        }

        return asset('images/clients/'.$this->client_logo);
    }

    /**
     * Get all images media collection.
     *
     * @return Collection<int, Media>
     */
    public function getMediaGalleryAttribute(): Collection
    {
        return $this->getMedia('images');
    }
}
