<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConsularController extends AbstractController
{
    private const CONSULATE_SITE = 'https://consulsencasa.sn/';

    #[Route('/consulat', name: 'consulate_legacy')]
    #[Route('/services-consulaires', name: 'consular_index')]
    #[Route('/services-consulaires/{slug}', name: 'consular_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    #[Route('/rendez-vous', name: 'appointment_index')]
    #[Route('/rendez-vous/demander', name: 'appointment_book')]
    #[Route('/rendez-vous/confirmation', name: 'appointment_confirmation')]
    #[Route('/rendez-vous/suivi', name: 'appointment_track')]
    #[Route('/rendez-vous/annuler', name: 'appointment_cancel', methods: ['GET', 'POST'])]
    public function legacy(): Response
    {
        return $this->redirect(self::CONSULATE_SITE, 301);
    }
}
