<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LegalController extends AbstractController
{
    #[Route('/mentions-legales', name: 'legal_notice')]
    public function notice(): Response
    {
        return $this->render('legal/notice.html.twig', [
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Mentions légales', null],
            ],
        ]);
    }

    #[Route('/confidentialite', name: 'privacy')]
    public function privacy(): Response
    {
        return $this->render('legal/privacy.html.twig', [
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Confidentialité', null],
            ],
        ]);
    }
}
