<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\NewsArticle;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<NewsArticle> */
class NewsArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NewsArticle::class);
    }

    /** @return list<NewsArticle> */
    public function findPublished(string $locale = 'fr', int $page = 1, int $perPage = 9): array
    {
        $page = max(1, $page);

        return $this->publishedQuery($locale)
            ->orderBy('n.publishedAt', 'DESC')
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();
    }

    public function countPublished(string $locale = 'fr'): int
    {
        return (int) $this->publishedQuery($locale)
            ->select('COUNT(n.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<NewsArticle> */
    public function findLatest(int $limit = 3, string $locale = 'fr'): array
    {
        return $this->publishedQuery($locale)
            ->orderBy('n.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findPublishedBySlug(string $slug, string $locale = 'fr'): ?NewsArticle
    {
        return $this->findOneBy([
            'slug' => $slug,
            'locale' => $locale,
            'status' => PublicationStatus::Published,
        ]);
    }

    public function countByStatus(PublicationStatus $status): int
    {
        return (int) $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->andWhere('n.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<NewsArticle> */
    public function search(string $term, string $locale = 'fr', int $limit = 10): array
    {
        return $this->publishedQuery($locale)
            ->andWhere('LOWER(n.title) LIKE :term OR LOWER(n.excerpt) LIKE :term OR LOWER(n.content) LIKE :term')
            ->setParameter('term', '%'.$term.'%')
            ->orderBy('n.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    private function publishedQuery(string $locale): \Doctrine\ORM\QueryBuilder
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.status = :status')
            ->andWhere('n.locale = :locale')
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale);
    }
}
