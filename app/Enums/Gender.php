<?php

namespace App\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'Male',
            self::Female => 'Female',
        };
    }

    public static function fromTalenta(?string $value): ?self
    {
        return match (strtolower((string) $value)) {
            'male', 'm', 'laki-laki', 'l' => self::Male,
            'female', 'f', 'perempuan', 'p' => self::Female,
            default => null,
        };
    }
}
