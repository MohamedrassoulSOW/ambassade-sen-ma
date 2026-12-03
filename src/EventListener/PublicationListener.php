<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\SluggableInterface;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsDoctrineListener(event: Events::prePersist)]
#[AsDoctrineListener(event: Events::preUpdate)]
final class PublicationListener
{
    public function __construct(private readonly SluggerInterface $slugger)
    {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $this->prepare($args->getObject(), $args->getObjectManager());
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        $this->prepare($entity, $args->getObjectManager());
        $manager = $args->getObjectManager();
        if ($manager instanceof EntityManagerInterface) {
            $manager->getUnitOfWork()->recomputeSingleEntityChangeSet($manager->getClassMetadata($entity::class), $entity);
        }
    }

    private function prepare(object $entity, object $manager): void
    {
        if ($entity instanceof SluggableInterface && $entity->getSlug() === '' && $entity->getTitle() !== '') {
            $base = (string) $this->slugger->slug($entity->getTitle())->lower();
            $base = $base !== '' ? $base : 'contenu';
            $slug = $base;
            $index = 2;
            $repository = $manager->getRepository($entity::class);
            while ($repository->findOneBy(['slug' => $slug, 'locale' => $entity->getLocale()]) !== null) {
                $slug = $base.'-'.$index;
                ++$index;
            }
            $entity->setSlug($slug);
        }

        if (!method_exists($entity, 'getStatus') || !method_exists($entity, 'getPublishedAt') || !method_exists($entity, 'setPublishedAt')) {
            return;
        }

        if ($entity->getStatus() === PublicationStatus::Published && $entity->getPublishedAt() === null) {
            $entity->setPublishedAt(new \DateTimeImmutable());
        }
    }
}
