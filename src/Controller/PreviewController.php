<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\BlogPost;
use App\Entity\NewsArticle;
use App\Entity\Page;
use App\Enum\PageSection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_EDITOR')]
final class PreviewController extends AbstractController
{
    #[Route('/apercu/page/{id}', name: 'preview_page')]
    public function page(Page $page): Response
    {
        $index = match ($page->getSection()) {
            PageSection::Embassy => ['L’Ambassade', 'embassy_index'],
            PageSection::Relations => ['Relations Sénégal–Maroc', 'relations_index'],
            PageSection::Senegal => ['Découvrir le Sénégal', 'senegal_index'],
        };

        return $this->render('content/show.html.twig', [
            'page' => $page,
            'preview' => true,
            'breadcrumb' => [
                ['Accueil', 'home'],
                [$index[0], $index[1]],
                [$page->getTitle(), null],
            ],
        ]);
    }

    #[Route('/apercu/actualite/{id}', name: 'preview_news')]
    public function news(NewsArticle $article): Response
    {
        return $this->render('news/show.html.twig', [
            'article' => $article,
            'preview' => true,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Actualités', 'news_index'],
                [$article->getTitle(), null],
            ],
        ]);
    }

    #[Route('/apercu/blog/{id}', name: 'preview_blog')]
    public function blog(BlogPost $post): Response
    {
        return $this->render('blog/show.html.twig', [
            'post' => $post,
            'preview' => true,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Blog', 'blog_index'],
                [$post->getTitle(), null],
            ],
        ]);
    }
}
