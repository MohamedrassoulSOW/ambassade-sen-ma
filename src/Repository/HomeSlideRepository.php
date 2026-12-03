<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\HomeSlide;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<HomeSlide> */
class HomeSlideRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HomeSlide::class);
    }

    /** @return list<HomeSlide> */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.published = true')
            ->orderBy('s.position', 'ASC')
            ->addOrderBy('s.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
