<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Service\AuditLogger;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener]
final class SecurityAuditListener
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function __invoke(LoginSuccessEvent $event): void
    {
        $this->auditLogger->log('security.login', $event->getUser()->getUserIdentifier(), 'Connexion à l’administration');
    }
}
