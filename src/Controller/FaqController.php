<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FaqItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FaqController extends AbstractController
{
    #[Route('/faq', name: 'faq')]
    public function index(FaqItemRepository $faq): Response
    {
        $items = $faq->findPublished();
        $grouped = [];
        foreach ($items as $item) {
            $grouped[$item->getTheme()][] = $item;
        }

        return $this->render('faq/index.html.twig', [
            'groups' => $grouped,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Foire aux questions', null],
            ],
        ]);
    }
}
