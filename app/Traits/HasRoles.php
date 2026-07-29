<?php

namespace App\Traits;

use App\Models\Department;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRoles
{
    /**
     * Get all roles assigned to the user.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withTimestamps();
    }

    /**
     * Assign a specific role to the user.
     */
    public function assignRole(Role|string|int $role): self
    {
        $roleModel = $this->resolveRoleModel($role);
        if ($roleModel !== null) {
            $this->roles()->syncWithoutDetaching([$roleModel->id]);
        }

        return $this;
    }

    /**
     * Remove a specific role from the user.
     */
    public function removeRole(Role|string|int $role): self
    {
        $roleModel = $this->resolveRoleModel($role);
        if ($roleModel !== null) {
            $this->roles()->detach($roleModel->id);
        }

        return $this;
    }

    /**
     * Sync roles assigned to the user.
     *
     * @param  array<int, int|string|Role>  $roles
     */
    public function syncRoles(array $roles): self
    {
        $roleIds = array_filter(array_map(function ($r) {
            $model = $this->resolveRoleModel($r);

            return $model ? $model->id : null;
        }, $roles));

        $this->roles()->sync($roleIds);

        return $this;
    }

    /**
     * Check if the user holds a specific role.
     */
    public function hasRole(Role|string|int $role, Department|int|null $department = null): bool
    {
        $roleModel = $this->resolveRoleModel($role);
        if ($roleModel === null) {
            return false;
        }

        $departmentId = $this->resolveDepartmentId($department);

        return $this->roles()
            ->where('roles.id', $roleModel->id)
            ->when($departmentId !== null, fn ($q) => $q->where('roles.department_id', $departmentId))
            ->exists();
    }

    /**
     * Get user's roles scoped to a specific department.
     *
     * @return Collection<int, Role>
     */
    public function getRolesForDepartment(Department|int $department): Collection
    {
        $departmentId = $this->resolveDepartmentId($department);

        return $this->roles()->where('roles.department_id', $departmentId)->get();
    }

    /**
     * Helper to resolve role instance by instance, ID, or slug.
     */
    protected function resolveRoleModel(Role|string|int $role): ?Role
    {
        if ($role instanceof Role) {
            return $role;
        }

        if (is_numeric($role)) {
            return Role::find($role);
        }

        return Role::where('slug', $role)->first();
    }

    /**
     * Helper to resolve department ID from instance or ID.
     */
    protected function resolveDepartmentId(Department|int|null $department): ?int
    {
        if ($department instanceof Department) {
            return $department->id;
        }

        return $department;
    }
}
