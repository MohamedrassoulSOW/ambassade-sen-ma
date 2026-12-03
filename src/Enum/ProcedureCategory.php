<?php

declare(strict_types=1);

namespace App\Enum;

enum ProcedureCategory: string
{
    case Identity = 'identite';
    case CivilStatus = 'etat-civil';
    case Legalisation = 'legalisation';
    case Travel = 'voyage';
    case Other = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::Identity => 'Identité et séjour',
            self::CivilStatus => 'État civil',
            self::Legalisation => 'Légalisation',
            self::Travel => 'Voyage',
            self::Other => 'Autre démarche',
        };
    }
}
