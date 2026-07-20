<?php

namespace App\Enums;

enum ChecklistType: string
{
    case In = 'in';
    case Out = 'out';

    public function label(): string
    {
        return match ($this) {
            self::In => 'Onboarding (IN)',
            self::Out => 'Offboarding (OUT)',
        };
    }
}
