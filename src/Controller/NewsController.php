<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\MediaItemRepository;
use App\Repository\NewsArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsController extends AbstractController
{
    #[Route('/actualites', name: 'news_index')]
    public function index(Request $request, NewsArticleRepository $news): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 9;
        $total = $news->countPublished();

        return $this->render('news/index.html.twig', [
            'articles' => $news->findPublished('fr', $page, $perPage),
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Actualités', null],
            ],
        ]);
    }

    #[Route('/actualites/mediatheque', name: 'media_index')]
    public function media(MediaItemRepository $media): Response
    {
        return $this->render('news/media.html.twig', [
            'items' => $media->findPublished(),
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Actualités', 'news_index'],
                ['Médiathèque', null],
            ],
        ]);
    }

    #[Route('/actualites/{slug}', name: 'news_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function show(string $slug, NewsArticleRepository $news): Response
    {
        $article = $news->findPublishedBySlug($slug);
        if ($article === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('news/show.html.twig', [
            'article' => $article,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Actualités', 'news_index'],
                [$article->getTitle(), null],
            ],
        ]);
    }
}
