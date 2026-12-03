<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\AppointmentReason;
use App\Entity\TimeSlot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<TimeSlot> */
class TimeSlotRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TimeSlot::class);
    }

    /** @return list<TimeSlot> */
    public function findOpenForReason(AppointmentReason $reason, \DateTimeImmutable $from, \DateTimeImmutable $until, int $limit = 40): array
    {
        /** @var list<TimeSlot> $slots */
        $slots = $this->createQueryBuilder('s')
            ->andWhere('s.blocked = false')
            ->andWhere('s.startsAt > :from')
            ->andWhere('s.startsAt < :until')
            ->andWhere('s.reason IS NULL OR s.reason = :reason')
            ->setParameter('from', $from)
            ->setParameter('until', $until)
            ->setParameter('reason', $reason)
            ->orderBy('s.startsAt', 'ASC')
            ->getQuery()
            ->getResult();

        $open = [];
        $appointments = $this->getEntityManager()->getRepository(\App\Entity\Appointment::class);
        foreach ($slots as $slot) {
            if (!$appointments instanceof AppointmentRepository) {
                break;
            }
            if ($appointments->countOccupying($slot) < $slot->getCapacity()) {
                $open[] = $slot;
            }
            if (count($open) >= $limit) {
                break;
            }
        }

        return $open;
    }
}
