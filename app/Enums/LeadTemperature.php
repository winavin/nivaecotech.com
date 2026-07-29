<?php

namespace App\Enums;

enum LeadTemperature: string
{
    case Cold = 'cold';
    case Warm = 'warm';
    case Hot = 'hot';

    public function label(): string
    {
        return match ($this) {
            self::Cold => 'Cold',
            self::Warm => 'Warm',
            self::Hot => 'Hot',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Cold => 'info',
            self::Warm => 'warning',
            self::Hot => 'error',
        };
    }
}
