<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DerogationRequest;
use App\Enum\DerogationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<DerogationRequest> */
class DerogationRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DerogationRequest::class);
    }

    public function countOpen(): int
    {
        return (int) $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->andWhere('d.status != :done')
            ->setParameter('done', DerogationStatus::Done)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
