<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PositionResource;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PositionApiController extends Controller
{
    /**
     * Display a listing of positions.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Position::query()->with(['department', 'role', 'parent', 'children', 'users']);

        if ($request->has('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        } elseif ($request->boolean('global')) {
            $query->whereNull('department_id');
        }

        return PositionResource::collection($query->get());
    }

    /**
     * Store a newly created position seat.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'role_id' => 'required|exists:roles,id',
            'parent_position_id' => 'nullable|exists:positions,id',
        ]);

        /** @var Role|null $role */
        $role = Role::find($validated['role_id']);
        if ($role && $role->slug === 'super-admin') {
            return response()->json(['message' => 'The Super Admin role cannot be assigned to position seats.'], 403);
        }

        $position = Position::create($validated);

        return response()->json([
            'message' => 'Position created successfully.',
            'data' => new PositionResource($position->load(['department', 'role', 'parent', 'children', 'users'])),
        ], 201);
    }

    /**
     * Display the specified position.
     */
    public function show(Position $position): PositionResource
    {
        return new PositionResource($position->load(['department', 'role', 'parent', 'children', 'users']));
    }

    /**
     * Update the specified position seat.
     */
    public function update(Request $request, Position $position): JsonResponse
    {
        if ($position->role?->slug === 'super-admin') {
            return response()->json(['message' => 'The Super Admin position seat cannot be edited.'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'role_id' => 'sometimes|required|exists:roles,id',
            'parent_position_id' => 'nullable|exists:positions,id',
        ]);

        if (isset($validated['role_id'])) {
            /** @var Role|null $role */
            $role = Role::find($validated['role_id']);
            if ($role && $role->slug === 'super-admin') {
                return response()->json(['message' => 'The Super Admin role cannot be assigned to position seats.'], 403);
            }
        }

        if (isset($validated['parent_position_id']) && $validated['parent_position_id'] == $position->id) {
            return response()->json(['message' => 'A position cannot report to itself.'], 422);
        }

        $position->update($validated);

        return response()->json([
            'message' => 'Position updated successfully.',
            'data' => new PositionResource($position->fresh(['department', 'role', 'parent', 'children', 'users'])),
        ]);
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Position $position): JsonResponse
    {
        if ($position->role?->slug === 'super-admin') {
            return response()->json(['message' => 'The Super Admin position seat cannot be deleted.'], 403);
        }

        $position->delete();

        return response()->json([
            'message' => 'Position deleted successfully.',
        ]);
    }

    /**
     * Assign a user to a position seat.
     */
    public function assignUser(Request $request, Position $position): JsonResponse
    {
        if ($position->role?->slug === 'super-admin') {
            return response()->json(['message' => 'The Super Admin role cannot be assigned to users.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        /** @var User $user */
        $user = User::findOrFail($validated['user_id']);
        $user->assignPosition($position);

        return response()->json([
            'message' => 'User assigned to position successfully.',
            'data' => new PositionResource($position->fresh(['department', 'role', 'parent', 'children', 'users'])),
        ]);
    }

    /**
     * Detach a user from a position seat.
     */
    public function detachUser(Request $request, Position $position): JsonResponse
    {
        if ($position->role?->slug === 'super-admin') {
            return response()->json(['message' => 'Super Admin user assignment cannot be detached.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        /** @var User $user */
        $user = User::findOrFail($validated['user_id']);
        $user->removePosition($position);

        return response()->json([
            'message' => 'User detached from position successfully.',
            'data' => new PositionResource($position->fresh(['department', 'role', 'parent', 'children', 'users'])),
        ]);
    }
}
