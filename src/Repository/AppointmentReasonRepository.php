<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\AppointmentReason;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<AppointmentReason> */
class AppointmentReasonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AppointmentReason::class);
    }

    /** @return list<AppointmentReason> */
    public function findActive(string $locale = 'fr'): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.active = true')
            ->andWhere('r.locale = :locale')
            ->setParameter('locale', $locale)
            ->orderBy('r.position', 'ASC')
            ->addOrderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findActiveBySlug(string $slug, string $locale = 'fr'): ?AppointmentReason
    {
        return $this->findOneBy([
            'slug' => $slug,
            'locale' => $locale,
            'active' => true,
        ]);
    }
}
