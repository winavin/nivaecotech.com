<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $author
 * @property string $role
 * @property string $company
 * @property string $quote
 * @property string|null $tag
 * @property string|null $metric
 * @property string|null $initials
 * @property string|null $logo
 * @property int $rating
 * @property int $row
 * @property int $sort_order
 * @property string $status
 * @property bool $is_active
 * @property-read string $avatar_initials
 * @property-read string|null $logo_url
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    protected $fillable = [
        'client_business_id',
        'author',
        'role',
        'company',
        'quote',
        'tag',
        'metric',
        'initials',
        'logo',
        'rating',
        'row',
        'sort_order',
        'is_active',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'row' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function clientBusiness(): BelongsTo
    {
        return $this->belongsTo(ClientBusiness::class, 'client_business_id');
    }

    /**
     * Scope query to only published and active testimonials.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'published')->where('is_active', true);
    }

    /**
     * Scope query to published testimonials.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope query to draft testimonials.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Determine if the testimonial is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Determine if the testimonial is in draft state.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Scope query to order by sort_order and id.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Get 2-letter initials for avatar.
     */
    public function getAvatarInitialsAttribute(): string
    {
        if (! empty($this->initials)) {
            return strtoupper(substr($this->initials, 0, 3));
        }

        $parts = preg_split('/\s+/', trim($this->author));
        if (empty($parts) || empty($parts[0])) {
            return 'NE';
        }

        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 2));
        }

        return strtoupper(substr($parts[0], 0, 1).substr(end($parts), 0, 1));
    }

    /**
     * Get the logo URL, handling local client image assets or storage uploads.
     */
    public function getLogoUrlAttribute(): ?string
    {
        $clientLogo = $this->clientBusiness?->getFirstMediaUrl('logo');
        if (! empty($clientLogo)) {
            return $clientLogo;
        }

        if (empty($this->logo)) {
            return null;
        }

        if (Str::startsWith($this->logo, ['http://', 'https://'])) {
            return $this->logo;
        }

        if (file_exists(public_path('images/clients/'.$this->logo))) {
            return asset('images/clients/'.$this->logo);
        }

        if (file_exists(public_path('storage/'.$this->logo))) {
            return asset('storage/'.$this->logo);
        }

        return asset($this->logo);
    }
}
