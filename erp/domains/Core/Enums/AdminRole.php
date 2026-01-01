<?php

namespace Domains\Core\Enums;

use Domains\Core\Supports\Enum;

enum AdminRole: int
{
    use Enum;

    case ADMIN = 1;
    case SALE = 2;
    case INTER = 3;
    case LEADER_SALE = 4;
    case LEADER_INTER = 5;
    case ACCOUNTANT = 6;

    public function badge()
    {
        return match ($this) {
            self::ADMIN => 'bg-green text-green-fg',
            self::SALE => 'bg-yellow text-yellow-fg',
            self::INTER => 'bg-red text-red-fg',
            self::LEADER_SALE => 'bg-blue text-blue-fg',
            self::LEADER_INTER => 'bg-purple text-purple-fg',
            self::ACCOUNTANT => 'bg-teal text-teal-fg',
        };
    }
} 