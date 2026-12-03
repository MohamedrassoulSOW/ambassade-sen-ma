<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\AuditLog;
use App\Service\AuditLogger;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Bundle\SecurityBundle\Security;

#[AsDoctrineListener(event: Events::onFlush)]
final class ContentAuditListener
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly Security $security,
    ) {
    }

    public function onFlush(\Doctrine\ORM\Event\OnFlushEventArgs $args): void
    {
        if ($this->security->getUser() === null) {
            return;
        }

        $manager = $args->getObjectManager();
        $unitOfWork = $manager->getUnitOfWork();

        foreach ($unitOfWork->getScheduledEntityUpdates() as $entity) {
            if ($entity instanceof AuditLog || !method_exists($entity, 'getId')) {
                continue;
            }

            $changeSet = $unitOfWork->getEntityChangeSet($entity);
            if (!isset($changeSet['status']) || $changeSet['status'][0] === $changeSet['status'][1]) {
                continue;
            }

            $before = $changeSet['status'][0];
            $after = $changeSet['status'][1];
            $log = $this->auditLogger->create(
                'content.status',
                $entity::class.'#'.$entity->getId(),
                $this->label($before).' -> '.$this->label($after),
            );
            $manager->persist($log);
            $unitOfWork->computeChangeSet($manager->getClassMetadata(AuditLog::class), $log);
        }
    }

    private function label(mixed $value): string
    {
        if ($value instanceof \BackedEnum) {
            return (string) $value->value;
        }

        return (string) $value;
    }
}
