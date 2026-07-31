<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case ToBeVerified = 'to_be_verified';
    case Verified = 'verified';
    case Rejected = 'rejected';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::ToBeVerified => 'To Be Verified',
            self::Verified => 'Verified',
            self::Rejected => 'Rejected',
        };
    }

    /**
     * Get Mary UI / Tailwind badge color class.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::ToBeVerified => 'badge-warning',
            self::Verified => 'badge-success',
            self::Rejected => 'badge-error',
        };
    }
}
