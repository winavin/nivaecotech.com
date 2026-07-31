<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Chat\Models\ChatRoom;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model
{
    use HasFactory, HasSlug;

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

    protected $fillable = [
        'code',
        'name',
        'slug',
        'type',
        'system_type',
        'client_name',
        'location',
        'capacity_kwp',
        'budget',
        'contract_value',
        'status',
        'start_date',
        'target_completion_date',
        'description',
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
            ->saveSlugsTo('slug');
    }

    protected function casts(): array
    {
        return [
            'capacity_kwp' => 'decimal:2',
            'budget' => 'decimal:2',
            'contract_value' => 'decimal:2',
            'start_date' => 'date',
            'target_completion_date' => 'date',
        ];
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

    public function getFormattedCapacityAttribute(): string
    {
        if ($this->capacity_kwp >= 1000) {
            return number_format($this->capacity_kwp / 1000, 2).' MWp';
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

    /**
     * Get associated chat room for project.
     *
     * @return HasOne<ChatRoom, $this>
     */
    public function chatRoom(): HasOne
    {
        return $this->hasOne(ChatRoom::class);
    }
}
