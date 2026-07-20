<?php

namespace App\Enums;

enum ContractStatus: string
{
    case Pending = 'pending';
    case Done = 'done';
    case Hold = 'hold';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Done => 'Done',
            self::Hold => 'Hold',
        };
    }
}
