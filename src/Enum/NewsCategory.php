<?php

declare(strict_types=1);

namespace App\Enum;

enum NewsCategory: string
{
    case Statement = 'communique';
    case Notice = 'annonce';
    case Event = 'evenement';
    case Cooperation = 'cooperation';

    public function label(): string
    {
        return match ($this) {
            self::Statement => 'Communiqué',
            self::Notice => 'Annonce',
            self::Event => 'Événement',
            self::Cooperation => 'Coopération',
        };
    }
}
