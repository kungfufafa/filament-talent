<?php

namespace App\Enums;

enum ReprimandType: string
{
    case Sp1 = 'sp1';
    case Sp2 = 'sp2';
    case Sp3 = 'sp3';

    public function label(): string
    {
        return match ($this) {
            self::Sp1 => 'SP 1',
            self::Sp2 => 'SP 2',
            self::Sp3 => 'SP 3',
        };
    }
}
