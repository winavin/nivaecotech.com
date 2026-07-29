<?php

namespace App\Models;

use App\Traits\HasHierarchy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectUserPosition extends Model
{
    use HasFactory, HasHierarchy;

    /**
     * {@inheritdoc}
     */
    protected function hierarchyParentColumn(): string
    {
        return 'parent_project_user_position_id';
    }

    protected $table = 'project_user_positions';

    protected $fillable = [
        'project_id',
        'user_id',
        'position_id',
        'parent_project_user_position_id',
        'order',
    ];

    /**
     * Get the project associated with this seat assignment.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the assigned user / employee.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the position template.
     *
     * @return BelongsTo<Position, $this>
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get the direct parent seat in the project tree.
     *
     * @return BelongsTo<ProjectUserPosition, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProjectUserPosition::class, 'parent_project_user_position_id');
    }

    /**
     * Get direct child seats in the project tree.
     *
     * @return HasMany<ProjectUserPosition, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(ProjectUserPosition::class, 'parent_project_user_position_id')->orderBy('order');
    }
}
