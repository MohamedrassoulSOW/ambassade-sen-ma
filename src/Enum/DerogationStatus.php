<?php

declare(strict_types=1);

namespace App\Enum;

enum DerogationStatus: string
{
    case Received = 'recue';
    case Review = 'en_cours';
    case Complement = 'complement';
    case Done = 'traitee';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Reçue',
            self::Review => 'En cours',
            self::Complement => 'Complément demandé',
            self::Done => 'Traitée',
        };
    }
}
