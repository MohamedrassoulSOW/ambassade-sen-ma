<?php

declare(strict_types=1);

namespace App\Controller;

use App\Enum\PageSection;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SectionController extends AbstractController
{
    #[Route('/ambassade', name: 'embassy_index')]
    public function embassy(PageRepository $pages): Response
    {
        return $this->sectionIndex(
            PageSection::Embassy,
            'L’Ambassade',
            'La mission diplomatique du Sénégal au Royaume du Maroc : mandat, organisation et informations institutionnelles.',
            $pages,
            [
                ['Accueil', 'home'],
                ['L’Ambassade', null],
            ],
        );
    }

    #[Route('/ambassade/{slug}', name: 'embassy_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function embassyShow(string $slug, PageRepository $pages): Response
    {
        return $this->sectionShow(PageSection::Embassy, $slug, 'embassy_index', 'L’Ambassade', $pages);
    }

    #[Route('/relations-senegal-maroc', name: 'relations_index')]
    public function relations(PageRepository $pages): Response
    {
        return $this->sectionIndex(
            PageSection::Relations,
            'Relations Sénégal–Maroc',
            'Coopération bilatérale, rencontres officielles et partenariats. Les contenus sont publiés après validation de l’Ambassade.',
            $pages,
            [
                ['Accueil', 'home'],
                ['Relations Sénégal–Maroc', null],
            ],
        );
    }

    #[Route('/relations-senegal-maroc/{slug}', name: 'relations_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function relationsShow(string $slug, PageRepository $pages): Response
    {
        return $this->sectionShow(PageSection::Relations, $slug, 'relations_index', 'Relations Sénégal–Maroc', $pages);
    }

    #[Route('/decouvrir-le-senegal', name: 'senegal_index')]
    public function senegal(PageRepository $pages): Response
    {
        return $this->sectionIndex(
            PageSection::Senegal,
            'Découvrir le Sénégal',
            'Repères sur le pays, ses institutions, son économie, son tourisme et sa culture.',
            $pages,
            [
                ['Accueil', 'home'],
                ['Découvrir le Sénégal', null],
            ],
        );
    }

    #[Route('/decouvrir-le-senegal/{slug}', name: 'senegal_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function senegalShow(string $slug, PageRepository $pages): Response
    {
        return $this->sectionShow(PageSection::Senegal, $slug, 'senegal_index', 'Découvrir le Sénégal', $pages);
    }

    /** @param list<array{0: string, 1: string|null}> $breadcrumb */
    private function sectionIndex(PageSection $section, string $title, string $introduction, PageRepository $pages, array $breadcrumb): Response
    {
        return $this->render('content/index.html.twig', [
            'title' => $title,
            'introduction' => $introduction,
            'pages' => $pages->findPublishedBySection($section),
            'breadcrumb' => $breadcrumb,
        ]);
    }

    private function sectionShow(PageSection $section, string $slug, string $indexRoute, string $indexLabel, PageRepository $pages): Response
    {
        $page = $pages->findPublishedBySlug($section, $slug);
        if ($page === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('content/show.html.twig', [
            'page' => $page,
            'siblings' => $pages->findPublishedBySection($section),
            'indexRoute' => $indexRoute,
            'breadcrumb' => [
                ['Accueil', 'home'],
                [$indexLabel, $indexRoute],
                [$page->getTitle(), null],
            ],
        ]);
    }
}
