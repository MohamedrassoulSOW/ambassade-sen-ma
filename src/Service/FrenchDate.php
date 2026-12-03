<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\TimeSlot;

final class FrenchDate
{
    /** @var array<int, string> */
    private const DAYS = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];

    /** @var array<int, string> */
    private const MONTHS = [
        1 => 'janvier',
        2 => 'février',
        3 => 'mars',
        4 => 'avril',
        5 => 'mai',
        6 => 'juin',
        7 => 'juillet',
        8 => 'août',
        9 => 'septembre',
        10 => 'octobre',
        11 => 'novembre',
        12 => 'décembre',
    ];

    public function full(\DateTimeInterface $date): string
    {
        $day = self::DAYS[(int) $date->format('w')];
        $month = self::MONTHS[(int) $date->format('n')];

        return sprintf('%s %d %s %d', $day, (int) $date->format('j'), $month, (int) $date->format('Y'));
    }

    public function day(\DateTimeInterface $date): string
    {
        return ucfirst($this->full($date));
    }

    public function slot(TimeSlot $slot): string
    {
        $start = $slot->getStartsAt();
        $end = $slot->getEndsAt();
        if ($start === null || $end === null) {
            return 'Créneau à préciser';
        }

        return sprintf('%s, %s – %s', $this->day($start), $start->format('H:i'), $end->format('H:i'));
    }
}
