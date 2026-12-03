<?php

declare(strict_types=1);

namespace App\Controller;

use App\Content\SiteContentProvisioner;
use App\Enum\PageSection;
use App\Repository\AnnouncementRepository;
use App\Repository\BlogPostRepository;
use App\Repository\FaqItemRepository;
use App\Repository\HomeSlideRepository;
use App\Repository\NewsArticleRepository;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads')]
        private readonly string $uploadDir,
    ) {
    }

    #[Route('/', name: 'home')]
    public function index(
        AnnouncementRepository $announcements,
        NewsArticleRepository $news,
        BlogPostRepository $posts,
        PageRepository $pages,
        FaqItemRepository $faq,
        HomeSlideRepository $slides,
        SiteContentProvisioner $content,
    ): Response {
        $content->ensure();

        return $this->render('home/index.html.twig', [
            'announcements' => $announcements->findVisible(new \DateTimeImmutable()),
            'news' => $news->findLatest(3),
            'posts' => $posts->findLatest(3),
            'slides' => $slides->findPublished(),
            'embassyPages' => $pages->findPublishedBySection(PageSection::Embassy),
            'relationPages' => $pages->findPublishedBySection(PageSection::Relations),
            'senegalPages' => $pages->findPublishedBySection(PageSection::Senegal),
            'faq' => $faq->findPublished(),
        ]);
    }

    #[Route('/diaporama/{filename}', name: 'slide_file', requirements: ['filename' => '[A-Za-z0-9._\-]+'])]
    public function slide(string $filename, HomeSlideRepository $slides): BinaryFileResponse
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            default => null,
        };
        $slide = $slides->findOneBy(['fileName' => $filename]);
        if ($mime === null || $slide === null || (!$slide->isPublished() && !$this->isGranted('ROLE_EDITOR'))) {
            throw $this->createNotFoundException();
        }

        $root = realpath($this->uploadDir);
        $path = realpath($this->uploadDir.'/'.$filename);
        $inside = $root !== false && $path !== false && str_starts_with($path, $root.DIRECTORY_SEPARATOR);
        if (!$inside || !is_file($path)) {
            throw $this->createNotFoundException();
        }

        $response = new BinaryFileResponse($path);
        $response->headers->set('Content-Type', $mime);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, $filename);

        return $response;
    }
}
