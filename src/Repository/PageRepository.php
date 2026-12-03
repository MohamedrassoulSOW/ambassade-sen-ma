<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Page;
use App\Enum\PageSection;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Page> */
class PageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Page::class);
    }

    /** @return list<Page> */
    public function findPublishedBySection(PageSection $section, string $locale = 'fr'): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.section = :section')
            ->andWhere('p.status = :status')
            ->andWhere('p.locale = :locale')
            ->setParameter('section', $section)
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale)
            ->orderBy('p.position', 'ASC')
            ->addOrderBy('p.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPublishedBySlug(PageSection $section, string $slug, string $locale = 'fr'): ?Page
    {
        return $this->findOneBy([
            'section' => $section,
            'slug' => $slug,
            'locale' => $locale,
            'status' => PublicationStatus::Published,
        ]);
    }

    /** @return list<Page> */
    public function search(string $term, string $locale = 'fr', int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->andWhere('p.locale = :locale')
            ->andWhere('LOWER(p.title) LIKE :term OR LOWER(p.excerpt) LIKE :term OR LOWER(p.content) LIKE :term')
            ->setParameter('status', PublicationStatus::Published)
            ->setParameter('locale', $locale)
            ->setParameter('term', '%'.$term.'%')
            ->orderBy('p.title', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
