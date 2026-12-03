<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ConsularProcedure;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<ConsularProcedure> */
class ConsularProcedureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConsularProcedure::class);
    }

    /** @return list<ConsularProcedure> */
    public function findPublished(string $locale = 'fr'): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->andWhere('p.locale = :locale')
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale)
            ->orderBy('p.position', 'ASC')
            ->addOrderBy('p.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPublishedBySlug(string $slug, string $locale = 'fr'): ?ConsularProcedure
    {
        return $this->findOneBy([
            'slug' => $slug,
            'locale' => $locale,
            'status' => PublicationStatus::Published,
        ]);
    }

    /** @return list<ConsularProcedure> */
    public function search(string $term, string $locale = 'fr', int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->andWhere('p.locale = :locale')
            ->andWhere('LOWER(p.title) LIKE :term OR LOWER(p.purpose) LIKE :term OR LOWER(p.requiredDocuments) LIKE :term')
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale)
            ->setParameter('term', '%'.$term.'%')
            ->orderBy('p.position', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
