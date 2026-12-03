<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\TimeSlot;
use App\Repository\TimeSlotRepository;
use Doctrine\ORM\EntityManagerInterface;

final class SlotPlanner
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TimeSlotRepository $slots,
    ) {
    }

    public function generate(\DateTimeImmutable $start, int $days): int
    {
        $timezone = new \DateTimeZone('Africa/Casablanca');
        $cursor = $start->setTimezone($timezone)->setTime(0, 0);
        $end = $cursor->modify(sprintf('+%d days', max(1, $days)));
        $hours = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '14:00', '14:30', '15:00', '15:30'];
        $now = new \DateTimeImmutable('now', $timezone);
        $created = 0;

        while ($cursor < $end) {
            if ((int) $cursor->format('N') < 6) {
                foreach ($hours as $hour) {
                    [$h, $m] = array_map(intval(...), explode(':', $hour));
                    $slotStart = $cursor->setTime($h, $m);
                    if ($slotStart <= $now || $this->slots->findOneBy(['startsAt' => $slotStart]) !== null) {
                        continue;
                    }

                    $slot = new TimeSlot();
                    $slot->setStartsAt($slotStart);
                    $slot->setEndsAt($slotStart->modify('+30 minutes'));
                    $slot->setCapacity(1);
                    $this->entityManager->persist($slot);
                    ++$created;
                }
            }

            $cursor = $cursor->modify('+1 day');
        }

        $this->entityManager->flush();

        return $created;
    }
}
