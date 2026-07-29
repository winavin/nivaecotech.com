<?php

namespace App\Models;

use App\Traits\HasHierarchy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamUser extends Model
{
    use HasFactory, HasHierarchy;

    /**
     * {@inheritdoc}
     */
    protected function hierarchyParentColumn(): string
    {
        return 'parent_team_user_id';
    }

    protected $table = 'team_user';

    protected $fillable = [
        'team_id',
        'user_id',
        'parent_team_user_id',
        'order',
    ];

    /**
     * Get team this member node belongs to.
     *
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get assigned user.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get parent team member node.
     *
     * @return BelongsTo<TeamUser, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(TeamUser::class, 'parent_team_user_id');
    }

    /**
     * Get child team member nodes.
     *
     * @return HasMany<TeamUser, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(TeamUser::class, 'parent_team_user_id')->orderBy('order');
    }
}
