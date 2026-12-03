<?php

declare(strict_types=1);

namespace App\Controller;

use App\Enum\PageSection;
use App\Enum\PublicationStatus;
use App\Repository\BlogPostRepository;
use App\Repository\NewsArticleRepository;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class SeoController extends AbstractController
{
    #[Route('/robots.txt', name: 'robots', priority: 10)]
    public function robots(): Response
    {
        $sitemap = $this->generateUrl('sitemap', [], UrlGeneratorInterface::ABSOLUTE_URL);
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /apercu\nSitemap: {$sitemap}\n";

        return new Response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    #[Route('/sitemap.xml', name: 'sitemap', priority: 10)]
    public function sitemap(
        PageRepository $pages,
        NewsArticleRepository $news,
        BlogPostRepository $posts,
    ): Response {
        $urls = [
            $this->absolute('home'),
            $this->absolute('embassy_index'),
            $this->absolute('relations_index'),
            $this->absolute('senegal_index'),
            $this->absolute('news_index'),
            $this->absolute('blog_index'),
            $this->absolute('media_index'),
            $this->absolute('faq'),
            $this->absolute('contact'),
            $this->absolute('derogation_request'),
            $this->absolute('diploma_request'),
            $this->absolute('legal_notice'),
            $this->absolute('privacy'),
        ];

        foreach ($pages->findPublishedBySection(PageSection::Embassy) as $page) {
            $urls[] = $this->absolute('embassy_show', ['slug' => $page->getSlug()]);
        }
        foreach ($pages->findPublishedBySection(PageSection::Relations) as $page) {
            $urls[] = $this->absolute('relations_show', ['slug' => $page->getSlug()]);
        }
        foreach ($pages->findPublishedBySection(PageSection::Senegal) as $page) {
            $urls[] = $this->absolute('senegal_show', ['slug' => $page->getSlug()]);
        }
        foreach ($news->findPublished('fr', 1, 100) as $article) {
            if ($article->getStatus() === PublicationStatus::Published) {
                $urls[] = $this->absolute('news_show', ['slug' => $article->getSlug()]);
            }
        }
        foreach ($posts->findPublished('fr', 1, 100) as $post) {
            if ($post->getStatus() === PublicationStatus::Published) {
                $urls[] = $this->absolute('blog_show', ['slug' => $post->getSlug()]);
            }
        }

        return $this->render('seo/sitemap.xml.twig', ['urls' => $urls], new Response(headers: ['Content-Type' => 'application/xml; charset=UTF-8']));
    }

    /** @param array<string, string> $parameters */
    private function absolute(string $route, array $parameters = []): string
    {
        return $this->generateUrl($route, $parameters, UrlGeneratorInterface::ABSOLUTE_URL);
    }
}
