<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Announcement;
use App\Enum\AnnouncementLevel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Announcement> */
class AnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Announcement::class);
    }

    /** @return list<Announcement> */
    public function findVisible(\DateTimeImmutable $moment): array
    {
        /** @var list<Announcement> $items */
        $items = $this->createQueryBuilder('a')
            ->andWhere('a.active = true')
            ->andWhere('a.startsAt <= :moment')
            ->andWhere('a.endsAt >= :moment')
            ->setParameter('moment', $moment)
            ->orderBy('a.startsAt', 'DESC')
            ->getQuery()
            ->getResult();

        usort($items, static function (Announcement $a, Announcement $b): int {
            return ($b->getLevel() === AnnouncementLevel::Urgent) <=> ($a->getLevel() === AnnouncementLevel::Urgent);
        });

        return $items;
    }
}
