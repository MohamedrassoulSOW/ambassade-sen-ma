<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\PortalSearch;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/recherche', name: 'search')]
    public function index(Request $request, PortalSearch $search): Response
    {
        $query = trim($request->query->getString('q'));

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'hits' => mb_strlen($query) >= 2 ? $search->search($query) : [],
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Recherche', null],
            ],
        ]);
    }
}
