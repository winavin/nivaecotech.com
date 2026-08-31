<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Provides efficient recursive CTE-based ancestor and descendant traversal
 * for self-referencing Eloquent models. Replaces N+1 PHP loops with a
 * single SQL recursive query per call.
 *
 * Each model using this trait must implement `hierarchyParentColumn()`
 * to return the name of the self-referencing FK column.
 */
trait HasHierarchy
{
    /**
     * Return the column name that points to the parent row's primary key.
     * Override this in each model.
     */
    abstract protected function hierarchyParentColumn(): string;

    /**
     * Get all ancestor rows up the reporting chain (single recursive query).
     *
     * @return Collection<int, static>
     */
    public function ancestors(): Collection
    {
        $parentCol = $this->hierarchyParentColumn();
        $parentId = $this->$parentCol;

        if ($parentId === null) {
            return new Collection;
        }

        $table = $this->getTable();
        $key = $this->getKeyName();

        $rows = DB::select("
            WITH RECURSIVE cte AS (
                SELECT * FROM `{$table}` WHERE `{$key}` = ?
                UNION ALL
                SELECT t.* FROM `{$table}` t
                INNER JOIN cte ON cte.`{$parentCol}` = t.`{$key}`
            )
            SELECT * FROM cte WHERE `{$key}` != ?
        ", [$parentId, $this->getKey()]);

        /** @var Collection<int, static> $collection */
        $collection = static::hydrate(array_map(static fn ($r) => (array) $r, $rows));

        return $collection;
    }

    /**
     * Get all descendant rows down the reporting chain (single recursive query).
     *
     * @return Collection<int, static>
     */
    public function descendants(): Collection
    {
        $parentCol = $this->hierarchyParentColumn();
        $table = $this->getTable();
        $key = $this->getKeyName();

        $rows = DB::select("
            WITH RECURSIVE cte AS (
                SELECT * FROM `{$table}` WHERE `{$key}` = ?
                UNION ALL
                SELECT t.* FROM `{$table}` t
                INNER JOIN cte ON t.`{$parentCol}` = cte.`{$key}`
            )
            SELECT * FROM cte WHERE `{$key}` != ?
        ", [$this->getKey(), $this->getKey()]);

        /** @var Collection<int, static> $collection */
        $collection = static::hydrate(array_map(static fn ($r) => (array) $r, $rows));

        return $collection;
    }
}
