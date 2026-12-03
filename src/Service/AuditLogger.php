<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\AuditLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

final class AuditLogger
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Security $security,
    ) {
    }

    public function log(string $action, string $subject, string $details = ''): void
    {
        $entry = $this->create($action, $subject, $details);
        $this->entityManager->persist($entry);
        $this->entityManager->flush();
    }

    public function create(string $action, string $subject, string $details = ''): AuditLog
    {
        $user = $this->security->getUser();
        $entry = new AuditLog();
        $entry->setActor($user?->getUserIdentifier() ?? 'systeme');
        $entry->setAction(mb_substr($action, 0, 80));
        $entry->setSubject(mb_substr($subject, 0, 180));
        $entry->setDetails(mb_substr($details, 0, 255));

        return $entry;
    }
}
