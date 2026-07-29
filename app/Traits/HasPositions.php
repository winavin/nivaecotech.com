<?php

namespace App\Traits;

use App\Models\Position;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasPositions
{
    /**
     * Get positions assigned to the user.
     *
     * @return BelongsToMany<Position, $this>
     */
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'user_positions')
            ->withTimestamps();
    }

    /**
     * Assign a position seat to the user (and automatically assign the position's role if present).
     */
    public function assignPosition(Position|int $position): self
    {
        $positionModel = $position instanceof Position ? $position : Position::find($position);

        if ($positionModel !== null) {
            $this->positions()->syncWithoutDetaching([$positionModel->id]);

            if ($positionModel->role_id && method_exists($this, 'assignRole')) {
                $this->assignRole($positionModel->role_id);
            }
        }

        return $this;
    }

    /**
     * Detach / remove a position seat from the user.
     */
    public function removePosition(Position|int $position): self
    {
        $positionId = $position instanceof Position ? $position->id : $position;
        $this->positions()->detach($positionId);

        return $this;
    }

    /**
     * Check if the user holds a specific position.
     */
    public function hasPosition(Position|int|string $position): bool
    {
        if ($position instanceof Position) {
            return $this->positions()->where('positions.id', $position->id)->exists();
        }

        if (is_numeric($position)) {
            return $this->positions()->where('positions.id', $position)->exists();
        }

        return $this->positions()->where('positions.name', $position)->exists();
    }
}
