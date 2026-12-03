<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DiplomaRequest;
use App\Enum\DiplomaStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<DiplomaRequest> */
class DiplomaRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DiplomaRequest::class);
    }

    public function countOpen(): int
    {
        return (int) $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->andWhere('d.status != :done')
            ->setParameter('done', DiplomaStatus::Done)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
