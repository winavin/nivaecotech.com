<?php

namespace App\Enums;

enum LeadEventType: string
{
    case Call = 'call';
    case Meeting = 'meeting';
    case Email = 'email';
    case Note = 'note';
    case Task = 'task';

    public function label(): string
    {
        return match ($this) {
            self::Call => 'Phone Call',
            self::Meeting => 'Meeting',
            self::Email => 'Email',
            self::Note => 'Note / Activity',
            self::Task => 'Task / Action',
        };
    }
}
