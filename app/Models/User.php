<?php

namespace App\Models;

use App\Enums\UserType;
use App\Traits\HasPositions;
use App\Traits\HasRoles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Modules\Chat\Models\ChatMessage;
use Modules\Chat\Models\ChatRoom;

/**
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $mobile
 * @property UserType $type
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'mobile', 'password', 'type'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasPositions, HasRoles, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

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
}
