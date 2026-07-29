<?php

namespace App\Models;

use App\Traits\HasHierarchy;
use Database\Factories\PositionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    /** @use HasFactory<PositionFactory> */
    use HasFactory, HasHierarchy;

    /**
     * {@inheritdoc}
     */
    protected function hierarchyParentColumn(): string
    {
        return 'parent_position_id';
    }

    protected $fillable = [
        'name',
        'department_id',
        'role_id',
        'parent_position_id',
    ];

    /**
     * Get the department this position belongs to (null if global).
     *
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the permission role assigned to this position.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the direct parent position this seat reports to.
     *
     * @return BelongsTo<Position, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'parent_position_id');
    }

    /**
     * Get direct child positions reporting to this seat.
     *
     * @return HasMany<Position, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Position::class, 'parent_position_id');
    }

    /**
     * Get users currently assigned to this position seat.
     *
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_positions')
            ->withTimestamps();
    }

    /**
     * Check if this position is a global position (not scoped to a department).
     */
    public function isGlobal(): bool
    {
        return $this->department_id === null;
    }

    /**
     * Check if this position is scoped to a specific department.
     */
    public function isDepartmentWise(): bool
    {
        return $this->department_id !== null;
    }
}
