<?php

declare(strict_types=1);

namespace App\Enum;

enum DiplomaDocumentKind: string
{
    case Diploma = 'diplome';
    case Passport = 'passeport';
    case ConsularCard = 'carte_consulaire';

    public function label(): string
    {
        return match ($this) {
            self::Diploma => 'Document à authentifier',
            self::Passport => 'Passeport',
            self::ConsularCard => 'Carte consulaire',
        };
    }
}
