<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\MediaItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class MediaFileController extends AbstractController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads')]
        private readonly string $uploadDir,
    ) {
    }

    #[Route('/fichiers/{filename}', name: 'media_file', requirements: ['filename' => '[A-Za-z0-9._\-]+'])]
    public function show(string $filename, MediaItemRepository $media): BinaryFileResponse
    {
        $item = $media->findOneBy(['fileName' => $filename]);
        if ($item === null || (!$item->isPublished() && !$this->isGranted('ROLE_EDITOR'))) {
            throw $this->createNotFoundException();
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($extension, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true)) {
            throw $this->createNotFoundException();
        }

        $root = realpath($this->uploadDir);
        $path = realpath($this->uploadDir.'/'.$filename);
        if ($root === false || $path === false || !is_file($path) || !str_starts_with($path, $root)) {
            throw $this->createNotFoundException();
        }

        $response = new BinaryFileResponse($path);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, $filename);

        return $response;
    }
}
