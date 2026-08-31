<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleApiController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index(): AnonymousResourceCollection
    {
        return RoleResource::collection(Role::where('slug', '!=', 'super-admin')->get());
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:roles,slug',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'parent_role_id' => 'nullable|exists:roles,id',
        ]);

        $role = Role::create($validated);

        return response()->json([
            'message' => 'Role created successfully.',
            'data' => new RoleResource($role),
        ], 201);
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role): RoleResource
    {
        return new RoleResource($role);
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, Role $role): JsonResponse
    {
        if ($role->slug === 'super-admin') {
            return response()->json(['message' => 'Super Admin role cannot be edited.'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:roles,slug,'.$role->id,
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'parent_role_id' => 'nullable|exists:roles,id',
        ]);

        $role->update($validated);

        return response()->json([
            'message' => 'Role updated successfully.',
            'data' => new RoleResource($role->fresh()),
        ]);
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): JsonResponse
    {
        if ($role->slug === 'super-admin') {
            return response()->json(['message' => 'Super Admin role cannot be deleted.'], 403);
        }

        $role->delete();

        return response()->json([
            'message' => 'Role deleted successfully.',
        ]);
    }

    /**
     * Assign a user to a role.
     */
    public function assignUser(Request $request, Role $role): JsonResponse
    {
        if ($role->slug === 'super-admin') {
            return response()->json(['message' => 'Super Admin role cannot be assigned to users.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        /** @var User $user */
        $user = User::findOrFail($validated['user_id']);
        $user->assignRole($role);

        return response()->json([
            'message' => 'User assigned to role successfully.',
            'data' => new RoleResource($role->fresh()),
        ]);
    }

    /**
     * Detach a user from a role.
     */
    public function detachUser(Request $request, Role $role): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        /** @var User $user */
        $user = User::findOrFail($validated['user_id']);
        $user->removeRole($role);

        return response()->json([
            'message' => 'User detached from role successfully.',
            'data' => new RoleResource($role->fresh()),
        ]);
    }
}
