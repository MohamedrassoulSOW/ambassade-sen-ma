<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class SlotAvailable extends Constraint
{
    public string $message = 'Ce créneau n’est plus disponible. Choisissez un autre horaire.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
