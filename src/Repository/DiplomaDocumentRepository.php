<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DiplomaDocument;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<DiplomaDocument> */
class DiplomaDocumentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DiplomaDocument::class);
    }
}
