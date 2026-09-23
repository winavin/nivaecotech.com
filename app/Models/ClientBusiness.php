<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ClientBusiness extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'owner_id',
        'name',
        'email',
        'phone',
        'website',
        'address',
        'notes',
        'show_on_welcome',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_on_welcome' => 'boolean',
        ];
    }

    /**
     * Register media collections for the client business.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->withResponsiveImages();
    }

    /**
     * Scope query to client businesses displayed on the welcome page.
     *
     * @param  Builder<ClientBusiness>  $query
     * @return Builder<ClientBusiness>
     */
    public function scopeShowOnWelcome(Builder $query): Builder
    {
        return $query->where('show_on_welcome', true);
    }

    /**
     * Get the logo media instance.
     */
    public function getLogoMediaAttribute(): ?Media
    {
        return $this->getFirstMedia('logo');
    }

    /**
     * Get the logo URL with fallback.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('logo') ?: null;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(ClientContact::class, 'client_business_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_business_id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'client_business_id');
    }
}
