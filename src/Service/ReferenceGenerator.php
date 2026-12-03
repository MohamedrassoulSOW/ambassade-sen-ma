<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\AppointmentRepository;

final class ReferenceGenerator
{
    public function __construct(private readonly AppointmentRepository $appointments)
    {
    }

    public function generate(): string
    {
        do {
            $reference = sprintf('RDV-%s-%s', date('Y'), strtoupper(bin2hex(random_bytes(3))));
        } while ($this->appointments->findOneBy(['reference' => $reference]) !== null);

        return $reference;
    }
}
