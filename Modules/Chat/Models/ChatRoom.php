<?php

namespace Modules\Chat\Models;

use App\Models\Department;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Team;
use App\Models\TeamUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class ChatRoom extends Model
{
    use HasFactory;

    protected $table = 'chat_rooms';

    protected $fillable = [
        'name',
        'type',
        'team_id',
        'project_id',
        'lead_id',
        'department_id',
        'created_by_id',
    ];

    /**
     * Get the members of the chat room.
     *
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'chat_room_members')
            ->withPivot(['id', 'role', 'last_read_at'])
            ->withTimestamps();
    }

    /**
     * Get raw member records.
     *
     * @return HasMany<ChatRoomMember, $this>
     */
    public function roomMembers(): HasMany
    {
        return $this->hasMany(ChatRoomMember::class, 'chat_room_id');
    }

    /**
     * Get messages in this room.
     *
     * @return HasMany<ChatMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'chat_room_id');
    }

    /**
     * Get team if team chat.
     *
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get project if project chat.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get lead if lead chat.
     *
     * @return BelongsTo<Lead, $this>
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * Get department if department chat.
     *
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get creator of the chat room.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Find or create auto chat room for a team.
     */
    public static function firstOrCreateForTeam(Team $team): self
    {
        return static::firstOrCreate(
            ['type' => 'team', 'team_id' => $team->id],
            ['name' => $team->name]
        );
    }

    /**
     * Find or create auto chat room for a project.
     */
    public static function firstOrCreateForProject(Project $project): self
    {
        return static::firstOrCreate(
            ['type' => 'project', 'project_id' => $project->id],
            ['name' => $project->name]
        );
    }

    /**
     * Find or create auto chat room for a department.
     */
    public static function firstOrCreateForDepartment(Department $department): self
    {
        return static::firstOrCreate(
            ['type' => 'department', 'department_id' => $department->id],
            ['name' => $department->name]
        );
    }

    /**
     * Find or create auto chat room for a lead (and optional team).
     */
    public static function firstOrCreateForLead(Lead $lead, ?Team $team = null): self
    {
        $query = static::where('type', 'lead')->where('lead_id', $lead->id);
        if ($team) {
            $query->where('team_id', $team->id);
        } else {
            $query->whereNull('team_id');
        }

        $existing = $query->first();
        if ($existing) {
            return $existing;
        }

        $name = $team ? $lead->name.' ('.$team->name.')' : $lead->name;

        return static::create([
            'type' => 'lead',
            'lead_id' => $lead->id,
            'team_id' => $team?->id,
            'name' => $name,
        ]);
    }

    /**
     * Find or create direct P2P chat room between two users.
     */
    public static function firstOrCreateDirect(int $user1Id, int $user2Id): self
    {
        $existing = static::where('type', 'direct')
            ->whereHas('members', function ($q) use ($user1Id) {
                $q->where('user_id', $user1Id);
            })
            ->whereHas('members', function ($q) use ($user2Id) {
                $q->where('user_id', $user2Id);
            })
            ->first();

        if ($existing) {
            return $existing;
        }

        $room = static::create([
            'type' => 'direct',
            'created_by_id' => $user1Id,
        ]);

        $room->members()->attach([$user1Id, $user2Id]);

        return $room;
    }

    /**
     * Resolve a chat room for a given entity type and ID using cache.
     */
    public static function resolveForEntity(string $type, int|string $id): ?self
    {
        $normalizedType = strtolower(trim($type));
        $entityId = (int) $id;

        if ($entityId <= 0) {
            return null;
        }

        $cacheKey = "chat_room_entity:{$normalizedType}:{$entityId}";

        $roomId = Cache::remember($cacheKey, now()->addDay(), function () use ($normalizedType, $entityId) {
            $room = match ($normalizedType) {
                'projects', 'project' => ($p = Project::find($entityId)) ? static::firstOrCreateForProject($p) : null,
                'leads', 'lead' => ($l = Lead::find($entityId)) ? static::firstOrCreateForLead($l) : null,
                'teams', 'team' => ($t = Team::find($entityId)) ? static::firstOrCreateForTeam($t) : null,
                'departments', 'department' => ($d = Department::find($entityId)) ? static::firstOrCreateForDepartment($d) : null,
                'users', 'user', 'direct' => auth()->check() ? static::firstOrCreateDirect(auth()->id(), $entityId) : null,
                default => null,
            };

            return $room?->id;
        });

        if (! $roomId) {
            Cache::forget($cacheKey);

            return null;
        }

        return static::find($roomId);
    }

    /**
     * Get entity-based URL path for this room.
     */
    public function getEntityUrl(?User $currentUser = null): string
    {
        if ($this->type === 'project' && $this->project_id) {
            return "/chat/projects/{$this->project_id}";
        }

        if ($this->type === 'lead' && $this->lead_id) {
            return "/chat/leads/{$this->lead_id}";
        }

        if ($this->type === 'team' && $this->team_id) {
            return "/chat/teams/{$this->team_id}";
        }

        if ($this->type === 'department' && $this->department_id) {
            return "/chat/departments/{$this->department_id}";
        }

        if ($this->type === 'direct') {
            $currentUser = $currentUser ?? auth()->user();
            if ($currentUser) {
                $otherUser = $this->members->firstWhere('id', '!=', $currentUser->id);
                if ($otherUser) {
                    return "/chat/users/{$otherUser->id}";
                }
            }
        }

        return "/chat/rooms/{$this->id}";
    }

    /**
     * Check if a given user has access to this chat room.
     */
    public function hasAccess(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($this->type === 'direct' || $this->type === 'custom') {
            return $this->members()->where('user_id', $user->id)->exists();
        }

        if ($this->type === 'team' && $this->team_id) {
            return TeamUser::where('team_id', $this->team_id)->where('user_id', $user->id)->exists();
        }

        if ($this->type === 'department' && $this->department_id) {
            $isUserInDepartmentTeam = $user->teams()->where('department_id', $this->department_id)->exists();
            if ($isUserInDepartmentTeam) {
                return true;
            }

            return $this->members()->where('user_id', $user->id)->exists();
        }

        if ($this->type === 'project' && $this->project_id) {
            $project = $this->project;
            if (! $project) {
                return false;
            }

            // 1. Check if user is project manager
            if ($project->project_manager_id === $user->id) {
                return true;
            }

            // 2. Check if user belongs to any team connected to this project
            $projectTeamIds = $project->teams()->pluck('teams.id');
            if ($projectTeamIds->isNotEmpty()) {
                $isUserInProjectTeam = TeamUser::whereIn('team_id', $projectTeamIds)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($isUserInProjectTeam) {
                    return true;
                }
            }

            // 3. Check direct membership
            return $this->members()->where('user_id', $user->id)->exists();
        }

        if ($this->type === 'lead' && $this->lead_id) {
            $lead = $this->lead;
            if (! $lead) {
                return false;
            }

            // 1. Check if user is assigned representative of lead
            if ($lead->assigned_user_id === $user->id) {
                return true;
            }

            // 2. Check if user is project manager of lead's project
            if ($lead->project && $lead->project->project_manager_id === $user->id) {
                return true;
            }

            // 3. Check if room is tied to a specific team & user belongs to it
            if ($this->team_id) {
                $isUserInTeam = TeamUser::where('team_id', $this->team_id)->where('user_id', $user->id)->exists();
                if ($isUserInTeam) {
                    return true;
                }
            }

            // 4. Check if user belongs to any team connected to lead's project
            if ($lead->project) {
                $projectTeamIds = $lead->project->teams()->pluck('teams.id');
                if ($projectTeamIds->isNotEmpty()) {
                    $isUserInProjectTeam = TeamUser::whereIn('team_id', $projectTeamIds)->where('user_id', $user->id)->exists();
                    if ($isUserInProjectTeam) {
                        return true;
                    }
                }
            }

            // 5. Check if user belongs to any team of assigned representative
            if ($lead->assignedUser) {
                $assignedUserTeamIds = $lead->assignedUser->teams()->pluck('teams.id');
                if ($assignedUserTeamIds->isNotEmpty()) {
                    $isUserInAssignedTeam = TeamUser::whereIn('team_id', $assignedUserTeamIds)->where('user_id', $user->id)->exists();
                    if ($isUserInAssignedTeam) {
                        return true;
                    }
                }
            }

            // 6. Direct membership fallback
            return $this->members()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Get resolved title for display.
     */
    public function getDisplayName(User $currentUser): string
    {
        if ($this->type === 'team') {
            return $this->team?->name ?? $this->name ?? 'Team Chat';
        }

        if ($this->type === 'department') {
            return $this->department?->name ?? $this->name ?? 'Department Chat';
        }

        if ($this->type === 'project') {
            return $this->project?->name ?? $this->name ?? 'Project Chat';
        }

        if ($this->type === 'lead') {
            $leadName = $this->lead?->name ?? $this->name ?? 'Lead Chat';

            return $this->team ? $leadName.' ('.$this->team->name.')' : $leadName;
        }

        if ($this->type === 'direct') {
            $otherUser = $this->members->firstWhere('id', '!=', $currentUser->id);

            return $otherUser ? $otherUser->name : 'Direct Message';
        }

        return $this->name ?? 'Group Chat';
    }
}
