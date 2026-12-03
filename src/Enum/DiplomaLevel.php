<?php

declare(strict_types=1);

namespace App\Enum;

enum DiplomaLevel: string
{
    case Baccalaureate = 'baccalaureat';
    case Licence = 'licence';
    case Master = 'master';
    case Doctorate = 'doctorat';
    case Other = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::Baccalaureate => 'Baccalauréat',
            self::Licence => 'Licence',
            self::Master => 'Master',
            self::Doctorate => 'Doctorat',
            self::Other => 'Autre diplôme',
        };
    }
}
