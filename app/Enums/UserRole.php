<?php

namespace App\Enums;

enum UserRole: string
{
    case Hr = 'hr';
    case Supervisor = 'supervisor';
    case Bod = 'bod';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::Hr => 'HR',
            self::Supervisor => 'Supervisor',
            self::Bod => 'BOD',
            self::Employee => 'Employee',
        };
    }
}
