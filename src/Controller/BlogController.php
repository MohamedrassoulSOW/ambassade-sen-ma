<?php

declare(strict_types=1);

namespace App\Controller;

use App\Content\SiteContentProvisioner;
use App\Enum\PublicationStatus;
use App\Repository\BlogMediaRepository;
use App\Repository\BlogPostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    public function __construct(
        private readonly SiteContentProvisioner $content,
        #[Autowire('%kernel.project_dir%/var/uploads')]
        private readonly string $uploadDir,
    ) {
    }

    #[Route('/blog', name: 'blog_index')]
    public function index(Request $request, BlogPostRepository $posts): Response
    {
        $this->content->ensure();
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 9;
        $total = $posts->countPublished();

        return $this->render('blog/index.html.twig', [
            'posts' => $posts->findPublished('fr', $page, $perPage),
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Blog', null],
            ],
        ]);
    }

    #[Route('/blog/medias/{filename}', name: 'blog_file', requirements: ['filename' => '[A-Za-z0-9._\-]+'], priority: 10)]
    public function media(string $filename, BlogPostRepository $posts, BlogMediaRepository $media): BinaryFileResponse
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
        if ($mime === null) {
            throw $this->createNotFoundException();
        }

        $item = $media->findOneBy(['fileName' => $filename]);
        $post = $item?->getPost() ?? $posts->findOneBy(['coverFileName' => $filename]);
        if ($post === null || ($post->getStatus() !== PublicationStatus::Published && !$this->isGranted('ROLE_EDITOR'))) {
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

    #[Route('/blog/{slug}', name: 'blog_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function show(string $slug, BlogPostRepository $posts): Response
    {
        $this->content->ensure();
        $post = $posts->findPublishedBySlug($slug);
        if ($post === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('blog/show.html.twig', [
            'post' => $post,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Blog', 'blog_index'],
                [$post->getTitle(), null],
            ],
        ]);
    }
}
