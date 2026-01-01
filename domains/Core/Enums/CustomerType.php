<?php

namespace Domains\Core\Enums;

use Domains\Core\Supports\Enum;

enum CustomerType: int
{
    use Enum;

    case EU = 1;
    case TM = 2;
    case CN = 3;

    public function label(): string
    {
        return match ($this) {
            self::EU => 'EU',
            self::TM => 'TM',
            self::CN => 'CN',
        };
    }
}