<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Page;
use App\Enum\PageSection;
use App\Repository\BlogPostRepository;
use App\Repository\FaqItemRepository;
use App\Repository\NewsArticleRepository;
use App\Repository\PageRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class PortalSearch
{
    public function __construct(
        private readonly PageRepository $pages,
        private readonly NewsArticleRepository $news,
        private readonly BlogPostRepository $posts,
        private readonly FaqItemRepository $faq,
        private readonly UrlGeneratorInterface $urls,
    ) {
    }

    /** @return list<SearchHit> */
    public function search(string $query): array
    {
        $term = $this->fold($query);
        if (mb_strlen($term) < 2) {
            return [];
        }

        $hits = [];
        if ($this->matches($term, 'dérogation titre de séjour étudiant', 'demande de dérogation étudiants')) {
            $hits[] = new SearchHit(
                'Étudiants',
                'Dérogation pour titre de séjour étudiant',
                $this->urls->generate('derogation_request'),
                'Déposer une demande de dérogation auprès de l’Ambassade à Rabat.',
            );
        }
        if ($this->matches($term, 'authentification des diplomes diplome licence master doctorat')) {
            $hits[] = new SearchHit(
                'Ambassade',
                'Authentification des diplômes',
                $this->urls->generate('diploma_request'),
                'Déposer une demande d’authentification de diplôme auprès de l’Ambassade à Rabat.',
            );
        }
        foreach ([PageSection::Embassy, PageSection::Relations, PageSection::Senegal] as $section) {
            foreach ($this->pages->findPublishedBySection($section) as $page) {
                if ($this->matches($term, $page->getTitle(), $page->getExcerpt(), $page->getContent())) {
                    $hits[] = new SearchHit('Page', $page->getTitle(), $this->pageUrl($page), $page->getExcerpt());
                }
            }
        }
        foreach ($this->news->findPublished('fr', 1, 100) as $article) {
            if ($this->matches($term, $article->getTitle(), $article->getExcerpt(), $article->getContent())) {
                $hits[] = new SearchHit(
                    'Actualité',
                    $article->getTitle(),
                    $this->urls->generate('news_show', ['slug' => $article->getSlug()]),
                    $article->getExcerpt(),
                );
            }
        }
        foreach ($this->posts->findPublished('fr', 1, 100) as $post) {
            if ($this->matches($term, $post->getTitle(), $post->getExcerpt(), $post->getContent())) {
                $hits[] = new SearchHit(
                    'Blog',
                    $post->getTitle(),
                    $this->urls->generate('blog_show', ['slug' => $post->getSlug()]),
                    $post->getExcerpt(),
                );
            }
        }
        foreach ($this->faq->findPublished() as $item) {
            if ($this->matches($term, $item->getQuestion(), $item->getAnswer())) {
                $hits[] = new SearchHit('Question fréquente', $item->getQuestion(), $this->urls->generate('faq').'#faq-'.$item->getId(), $item->getAnswer());
            }
        }

        return $hits;
    }

    private function matches(string $foldedTerm, string ...$parts): bool
    {
        return str_contains($this->fold(implode(' ', $parts)), $foldedTerm);
    }

    private function fold(string $value): string
    {
        $value = mb_strtolower(trim($value));

        return strtr($value, [
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c',
            'œ' => 'oe', 'æ' => 'ae',
        ]);
    }

    private function pageUrl(Page $page): string
    {
        $route = match ($page->getSection()) {
            PageSection::Embassy => 'embassy_show',
            PageSection::Relations => 'relations_show',
            PageSection::Senegal => 'senegal_show',
        };

        return $this->urls->generate($route, ['slug' => $page->getSlug()]);
    }
}
