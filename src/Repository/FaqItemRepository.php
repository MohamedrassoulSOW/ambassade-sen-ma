<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\FaqItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<FaqItem> */
class FaqItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FaqItem::class);
    }

    /** @return list<FaqItem> */
    public function findPublished(string $locale = 'fr'): array
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.published = true')
            ->andWhere('f.locale = :locale')
            ->setParameter('locale', $locale)
            ->orderBy('f.theme', 'ASC')
            ->addOrderBy('f.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** @return list<FaqItem> */
    public function findLatest(int $limit = 3, string $locale = 'fr'): array
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.published = true')
            ->andWhere('f.locale = :locale')
            ->setParameter('locale', $locale)
            ->orderBy('f.updatedAt', 'DESC')
            ->addOrderBy('f.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /** @return list<FaqItem> */
    public function search(string $term, string $locale = 'fr', int $limit = 10): array
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.published = true')
            ->andWhere('f.locale = :locale')
            ->andWhere('LOWER(f.question) LIKE :term OR LOWER(f.answer) LIKE :term')
            ->setParameter('locale', $locale)
            ->setParameter('term', '%'.$term.'%')
            ->orderBy('f.position', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
