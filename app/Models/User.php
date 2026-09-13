<?php

namespace App\Models;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Traits\HasPositions;
use App\Traits\HasRoles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Modules\Chat\Models\ChatMessage;
use Modules\Chat\Models\ChatRoom;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property int $id
 * @property string $name
 * @property string|null $slug
 * @property string|null $email
 * @property string|null $mobile
 * @property UserType $type
 * @property UserStatus $status
 * @property bool $can_login
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property int|null $current_team_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $avatar_url
 */
#[Fillable(['name', 'slug', 'email', 'mobile', 'password', 'type', 'status', 'can_login', 'current_team_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements HasMedia, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasPositions, HasRoles, HasSlug, InteractsWithMedia, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'can_login' => true,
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

    /**
     * Determine if user has the Super Administrator type/role.
     */
    public function isSuperAdmin(): bool
    {
        return $this->type === UserType::SuperAdmin || $this->hasRole('super-administrator') || $this->hasRole('super-admin');
    }

    /**
     * Determine if user is Admin or Super Admin.
     */
    public function isAdmin(): bool
    {
        return $this->type === UserType::Admin || $this->isSuperAdmin();
    }

    /**
     * Determine if user is Employee.
     */
    public function isEmployee(): bool
    {
        return $this->type === UserType::Employee;
    }

    /**
     * Determine if user is Customer.
     */
    public function isCustomer(): bool
    {
        return $this->type === UserType::Customer;
    }

    /**
     * Determine if user is Vendor.
     */
    public function isVendor(): bool
    {
        return $this->type === UserType::Vendor;
    }

    /**
     * Determine if user has any of the given UserTypes.
     */
    public function hasType(UserType ...$types): bool
    {
        return in_array($this->type, $types, true);
    }

    /**
     * Determine if user is currently onboarding.
     */
    public function isOnboarding(): bool
    {
        return $this->status === UserStatus::Onboarding;
    }

    /**
     * Determine if user is active.
     */
    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    /**
     * Determine if user is permitted to log in.
     */
    public function canLogin(): bool
    {
        return (bool) ($this->can_login ?? true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'type' => UserType::class,
            'status' => UserStatus::class,
            'can_login' => 'boolean',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /**
     * Get teams this user belongs to.
     *
     * @return BelongsToMany<Team, $this>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
            ->withPivot(['id', 'parent_team_user_id', 'order'])
            ->withTimestamps();
    }

    /**
     * Get the relationship for the current team.
     *
     * @return BelongsTo<Team, $this>
     */
    public function currentTeamRelation(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    /**
     * Get the user's current team.
     */
    public function currentTeam(): ?Team
    {
        if (session()->has('current_team_id')) {
            $team = $this->teams->firstWhere('id', session('current_team_id'));
            if ($team) {
                return $team;
            }
            if ($this->isAdmin()) {
                /** @var Team|null $adminTeam */
                $adminTeam = Team::find(session('current_team_id'));
                if ($adminTeam) {
                    return $adminTeam;
                }
            }
        }

        if ($this->current_team_id) {
            $team = $this->teams->firstWhere('id', $this->current_team_id);
            if (! $team && $this->isAdmin()) {
                /** @var Team|null $team */
                $team = Team::find($this->current_team_id);
            }

            if ($team) {
                session(['current_team_id' => $team->id]);

                return $team;
            }
        }

        $firstTeam = $this->teams->first();
        if ($firstTeam) {
            session(['current_team_id' => $firstTeam->id]);
        }

        return $firstTeam;
    }

    /**
     * Switch the user's current team.
     */
    public function switchTeam(Team|int|null $team): bool
    {
        $teamId = $team instanceof Team ? $team->id : $team;

        $this->forceFill(['current_team_id' => $teamId])->save();

        if ($teamId) {
            session(['current_team_id' => $teamId]);
        } else {
            session()->forget('current_team_id');
        }

        return true;
    }

    /**
     * Get current team attribute.
     */
    public function getCurrentTeamAttribute(): ?Team
    {
        return $this->currentTeam();
    }

    /**
     * Get all roles assignable/switchable for the user.
     *
     * @return Collection<int, Role>
     */
    public function allAssignableRoles(): Collection
    {
        $roles = $this->roles()->orderBy('name')->get();

        if ($this->isSuperAdmin()) {
            $superAdminRole = Role::whereIn('slug', ['super-administrator', 'super-admin'])->first();
            if ($superAdminRole && ! $roles->contains('id', $superAdminRole->id)) {
                $roles->prepend($superAdminRole);
            }
        }

        return $roles;
    }

    /**
     * Determine if the user holds multiple roles.
     */
    public function hasMultipleRoles(): bool
    {
        return $this->allAssignableRoles()->count() > 1;
    }

    /**
     * Get the user's active/current role.
     */
    public function currentRole(): ?Role
    {
        $roles = $this->allAssignableRoles();

        if (session()->has('current_role_id')) {
            $role = $roles->firstWhere('id', session('current_role_id'));
            if ($role) {
                return $role;
            }
        }

        $firstRole = $roles->first();
        if ($firstRole) {
            session(['current_role_id' => $firstRole->id]);
        }

        return $firstRole;
    }

    /**
     * Switch the user's current role.
     */
    public function switchRole(Role|int|null $role): bool
    {
        $roleId = $role instanceof Role ? $role->id : $role;

        if ($roleId) {
            session(['current_role_id' => $roleId]);
        } else {
            session()->forget('current_role_id');
        }

        return true;
    }

    /**
     * Get team user node instances for this user.
     *
     * @return HasMany<TeamUser, $this>
     */
    public function teamUsers(): HasMany
    {
        return $this->hasMany(TeamUser::class);
    }

    /**
     * Get chat rooms this user is a member of.
     *
     * @return BelongsToMany<ChatRoom, $this>
     */
    public function chatRooms(): BelongsToMany
    {
        return $this->belongsToMany(ChatRoom::class, 'chat_room_members')
            ->withPivot(['id', 'role', 'last_read_at'])
            ->withTimestamps();
    }

    /**
     * Get messages sent by this user.
     *
     * @return HasMany<ChatMessage, $this>
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Get user detail profile (address, bank, tax, aadhar, verification).
     *
     * @return HasOne<UserDetail, $this>
     */
    public function detail(): HasOne
    {
        return $this->hasOne(UserDetail::class);
    }

    /**
     * Get existing detail model or create default record for this user.
     */
    public function getOrCreateDetail(): UserDetail
    {
        return $this->detail ?? $this->detail()->create();
    }

    /**
     * Register media collections for the user.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile();
    }

    /**
     * Get the user's avatar URL or fall back to default public/images/user.png.
     */
    public function getAvatarUrlAttribute(): string
    {
        $mediaUrl = $this->getFirstMediaUrl('avatar');

        if ($mediaUrl) {
            return $mediaUrl;
        }

        return url('/images/user.png');
    }

    /**
     * Determine if the user has a custom avatar image stored via media library.
     */
    public function hasCustomAvatar(): bool
    {
        return $this->hasMedia('avatar');
    }

    /**
     * Get blog posts authored by this user.
     *
     * @return HasMany<Blog, $this>
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
}
