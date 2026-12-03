<?php

declare(strict_types=1);

namespace App\Enum;

enum DerogationKind: string
{
    case First = 'premiere';
    case Renewal = 'renouvellement';

    public function label(): string
    {
        return match ($this) {
            self::First => 'Première demande',
            self::Renewal => 'Renouvellement',
        };
    }
}
