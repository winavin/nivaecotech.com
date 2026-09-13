<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Employee = 'employee';
    case Customer = 'customer';
    case Vendor = 'vendor';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Employee => 'Employee',
            self::Customer => 'Customer',
            self::Vendor => 'Vendor',
        };
    }

    /**
     * Get Mary UI / Tailwind badge color class.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::SuperAdmin => 'badge-error',
            self::Admin => 'badge-warning',
            self::Employee => 'badge-primary',
            self::Customer => 'badge-info',
            self::Vendor => 'badge-accent',
        };
    }
}

// Backward compatibility alias for UserType
if (! class_exists('App\Enums\UserType', false)) {
    class_alias(UserRole::class, 'App\Enums\UserType');
}
