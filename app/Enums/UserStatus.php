<?php

namespace App\Enums;

enum UserStatus: string
{
    case Onboarding = 'onboarding';
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Onboarding => 'Onboarding',
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Suspended => 'Suspended',
        };
    }

    /**
     * Get Mary UI / Tailwind badge color class.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::Onboarding => 'badge-info',
            self::Active => 'badge-success',
            self::Inactive => 'badge-neutral',
            self::Suspended => 'badge-error',
        };
    }

    /**
     * Check if user is in onboarding status.
     */
    public function isOnboarding(): bool
    {
        return $this === self::Onboarding;
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
