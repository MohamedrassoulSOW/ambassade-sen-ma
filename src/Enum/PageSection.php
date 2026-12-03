<?php

declare(strict_types=1);

namespace App\Enum;

enum PageSection: string
{
    case Embassy = 'ambassade';
    case Relations = 'relations';
    case Senegal = 'senegal';

    public function label(): string
    {
        return match ($this) {
            self::Embassy => 'L’Ambassade',
            self::Relations => 'Relations Sénégal–Maroc',
            self::Senegal => 'Découvrir le Sénégal',
        };
    }
}
