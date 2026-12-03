<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\BlogPost;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<BlogPost> */
class BlogPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogPost::class);
    }

    /** @return list<BlogPost> */
    public function findPublished(string $locale = 'fr', int $page = 1, int $perPage = 9): array
    {
        $page = max(1, $page);

        return $this->publishedQuery($locale)
            ->orderBy('b.publishedAt', 'DESC')
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();
    }

    public function countPublished(string $locale = 'fr'): int
    {
        return (int) $this->publishedQuery($locale)
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<BlogPost> */
    public function findLatest(int $limit = 3, string $locale = 'fr'): array
    {
        return $this->publishedQuery($locale)
            ->orderBy('b.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findPublishedBySlug(string $slug, string $locale = 'fr'): ?BlogPost
    {
        return $this->findOneBy([
            'slug' => $slug,
            'locale' => $locale,
            'status' => PublicationStatus::Published,
        ]);
    }

    public function countByStatus(PublicationStatus $status): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->andWhere('b.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function publishedQuery(string $locale): \Doctrine\ORM\QueryBuilder
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.status = :status')
            ->andWhere('b.locale = :locale')
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale);
    }
}
