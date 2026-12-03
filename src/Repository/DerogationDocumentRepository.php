<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DerogationDocument;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<DerogationDocument> */
class DerogationDocumentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DerogationDocument::class);
    }
}
