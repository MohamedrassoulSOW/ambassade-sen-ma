<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Appointment;
use App\Entity\TimeSlot;
use App\Enum\AppointmentStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Appointment> */
class AppointmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Appointment::class);
    }

    public function countOccupying(TimeSlot $slot, ?Appointment $except = null): int
    {
        $statuses = array_values(array_filter(
            AppointmentStatus::cases(),
            static fn (AppointmentStatus $status): bool => $status->occupiesSlot(),
        ));

        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->andWhere('a.slot = :slot')
            ->andWhere('a.status IN (:statuses)')
            ->setParameter('slot', $slot)
            ->setParameter('statuses', $statuses);

        if ($except?->getId() !== null) {
            $qb->andWhere('a.id != :except')->setParameter('except', $except->getId());
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function findOneByReferenceAndEmail(string $reference, string $email): ?Appointment
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.reference = :reference')
            ->andWhere('LOWER(a.email) = :email')
            ->setParameter('reference', mb_strtoupper(trim($reference)))
            ->setParameter('email', mb_strtolower(trim($email)))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countByStatus(AppointmentStatus $status): int
    {
        return (int) $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->andWhere('a.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
