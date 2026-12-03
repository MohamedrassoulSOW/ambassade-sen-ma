<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\DiplomaDocument;
use App\Entity\DiplomaRequest;
use App\Enum\DiplomaDocumentKind;
use App\Form\DiplomaRequestType;
use App\Repository\DiplomaDocumentRepository;
use App\Repository\DiplomaRequestRepository;
use App\Service\AuditLogger;
use App\Service\FormGuard;
use App\Service\SiteSettings;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Routing\Attribute\Route;

final class DiplomaController extends AbstractController
{
    public function __construct(
        #[Autowire(service: 'limiter.diploma_form')]
        private readonly RateLimiterFactory $limiter,
        #[Autowire('%kernel.project_dir%/var/uploads/diplomes')]
        private readonly string $uploadDir,
        private readonly string $fromAddress,
        private readonly string $fromName,
    ) {
    }

    #[Route('/ambassade/authentification-des-diplomes', name: 'diploma_request')]
    public function request(
        Request $request,
        EntityManagerInterface $entityManager,
        DiplomaRequestRepository $requests,
        FormGuard $guard,
        SiteSettings $settings,
        MailerInterface $mailer,
        AuditLogger $auditLogger,
    ): Response {
        $dossier = new DiplomaRequest();
        $form = $this->createForm(DiplomaRequestType::class, $dossier);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $limit = $this->limiter->create($request->getClientIp() ?? 'anonymous')->consume(1);
            if (!$limit->isAccepted()) {
                $this->addFlash('error', 'Trop de demandes ont été envoyées. Réessayez dans quelques minutes.');

                return $this->redirectToRoute('diploma_request');
            }

            $honeypot = (string) $form->get('website')->getData();
            $startedAt = (int) $form->get('startedAt')->getData();
            if (trim($honeypot) !== '') {
                return $this->render('diploma/sent.html.twig', ['reference' => null]);
            }
            if ($guard->isExpired($startedAt)) {
                $form->addError(new FormError('Le formulaire a expiré. Rechargez la page puis recommencez.'));
            } elseif ($guard->isSpam($honeypot, $startedAt)) {
                $form->addError(new FormError('Merci de vérifier le formulaire avant de l’envoyer.'));
            } elseif ($form->isValid()) {
                $stored = $this->storeDocuments($dossier, [
                    DiplomaDocumentKind::Diploma->value => $form->get('diplomaFile')->getData(),
                    DiplomaDocumentKind::Passport->value => $form->get('passportFile')->getData(),
                    DiplomaDocumentKind::ConsularCard->value => $form->get('consularCardFile')->getData(),
                ]);
                if ($stored === null) {
                    $form->addError(new FormError('Les pièces n’ont pas pu être enregistrées. Réessayez.'));
                } else {
                    $dossier->setReference($this->nextReference($requests));
                    $dossier->setConsentAt(new \DateTimeImmutable());
                    $entityManager->persist($dossier);
                    $entityManager->flush();
                    $this->notifyEmbassy($dossier, $settings, $mailer);
                    $auditLogger->log('diploma.received', 'diploma#'.$dossier->getId(), $dossier->getReference());
                    $request->getSession()->set('diploma_reference', $dossier->getReference());

                    return $this->redirectToRoute('diploma_sent');
                }
            }
        }

        return $this->render('diploma/request.html.twig', [
            'form' => $form,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['L’Ambassade', 'embassy_index'],
                ['Authentification des diplômes', null],
            ],
        ]);
    }

    #[Route('/ambassade/authentification-des-diplomes/recue', name: 'diploma_sent')]
    public function sent(Request $request): Response
    {
        $reference = $request->getSession()->get('diploma_reference');
        if (!is_string($reference) || $reference === '') {
            return $this->redirectToRoute('diploma_request');
        }

        return $this->render('diploma/sent.html.twig', [
            'reference' => $reference,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['L’Ambassade', 'embassy_index'],
                ['Authentification des diplômes', 'diploma_request'],
                ['Demande reçue', null],
            ],
        ]);
    }

    #[Route('/admin/diplomes/pieces/{filename}', name: 'admin_diploma_file', requirements: ['filename' => '[a-f0-9]{32}\.(pdf|jpe?g|png|webp)'])]
    public function document(string $filename, DiplomaDocumentRepository $documents): BinaryFileResponse
    {
        $document = $documents->findOneBy(['storedName' => $filename]);
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => null,
        };
        if ($document === null || $mime === null || $document->getMimeType() !== $mime) {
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
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $document->getOriginalName());

        return $response;
    }

    private function nextReference(DiplomaRequestRepository $requests): string
    {
        do {
            $reference = sprintf('AUT-%s-%s', date('Y'), strtoupper(bin2hex(random_bytes(3))));
        } while ($requests->findOneBy(['reference' => $reference]) !== null);

        return $reference;
    }

    /**
     * @param array<string, mixed> $uploads
     *
     * @return list<string>|null
     */
    private function storeDocuments(DiplomaRequest $dossier, array $uploads): ?array
    {
        $stored = [];
        $extensions = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0775, true) && !is_dir($this->uploadDir)) {
            return null;
        }

        try {
            foreach ($uploads as $kindValue => $file) {
                $kind = DiplomaDocumentKind::tryFrom((string) $kindValue);
                if (!$kind instanceof DiplomaDocumentKind || !$file instanceof UploadedFile || !$file->isValid()) {
                    throw new \RuntimeException('Pièce manquante.');
                }
                $mime = (string) $file->getMimeType();
                $extension = $extensions[$mime] ?? null;
                if ($extension === null) {
                    throw new \RuntimeException('Type de fichier refusé.');
                }
                $name = bin2hex(random_bytes(16)).'.'.$extension;
                $file->move($this->uploadDir, $name);
                $stored[] = $name;

                $original = basename(str_replace('\\', '/', $file->getClientOriginalName()));
                $original = preg_replace('/[^\p{L}\p{N}._ -]+/u', '', $original) ?: 'piece.'.$extension;
                $document = new DiplomaDocument();
                $document->setStoredName($name);
                $document->setOriginalName(mb_substr((string) $original, 0, 180));
                $document->setMimeType($mime);
                $document->setKind($kind);
                $dossier->addDocument($document);
            }
        } catch (\Throwable) {
            $this->discard($stored);

            return null;
        }

        if (count($stored) !== 3) {
            $this->discard($stored);

            return null;
        }

        return $stored;
    }

    /** @param list<string> $stored */
    private function discard(array $stored): void
    {
        foreach ($stored as $name) {
            $path = $this->uploadDir.'/'.$name;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    private function notifyEmbassy(DiplomaRequest $dossier, SiteSettings $settings, MailerInterface $mailer): void
    {
        $copy = trim($settings->get('notification_email'));
        if ($copy === '' || filter_var($copy, FILTER_VALIDATE_EMAIL) === false) {
            return;
        }

        $email = (new Email())
            ->from(sprintf('%s <%s>', $this->fromName, $this->fromAddress))
            ->to($copy)
            ->replyTo($dossier->getEmail())
            ->subject('Authentification de diplôme : '.$dossier->getReference())
            ->text(implode("\n", [
                'Une demande d’authentification de diplôme a été déposée depuis le site.',
                'Référence : '.$dossier->getReference(),
                'Diplôme : '.$dossier->getLevel()->label().' — '.$dossier->getDiplomaTitle(),
                'Nom : '.$dossier->getFullName(),
                'Courriel : '.$dossier->getEmail(),
                'Le dossier est consultable dans l’espace de gestion.',
            ]));

        try {
            $mailer->send($email);
        } catch (\Throwable) {
        }
    }
}
