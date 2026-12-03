<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\DerogationDocument;
use App\Entity\DerogationRequest;
use App\Enum\DerogationDocumentKind;
use App\Form\DerogationRequestType;
use App\Repository\DerogationDocumentRepository;
use App\Repository\DerogationRequestRepository;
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

final class DerogationController extends AbstractController
{
    public function __construct(
        #[Autowire(service: 'limiter.derogation_form')]
        private readonly RateLimiterFactory $limiter,
        #[Autowire('%kernel.project_dir%/var/uploads/derogations')]
        private readonly string $uploadDir,
        private readonly string $fromAddress,
        private readonly string $fromName,
    ) {
    }

    #[Route('/etudiants/derogation-titre-de-sejour', name: 'derogation_request')]
    public function request(
        Request $request,
        EntityManagerInterface $entityManager,
        DerogationRequestRepository $requests,
        FormGuard $guard,
        SiteSettings $settings,
        MailerInterface $mailer,
        AuditLogger $auditLogger,
    ): Response {
        $dossier = new DerogationRequest();
        $form = $this->createForm(DerogationRequestType::class, $dossier);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $limit = $this->limiter->create($request->getClientIp() ?? 'anonymous')->consume(1);
            if (!$limit->isAccepted()) {
                $this->addFlash('error', 'Trop de demandes ont été envoyées. Réessayez dans quelques minutes.');

                return $this->redirectToRoute('derogation_request');
            }

            $honeypot = (string) $form->get('website')->getData();
            $startedAt = (int) $form->get('startedAt')->getData();
            if (trim($honeypot) !== '') {
                return $this->render('derogation/sent.html.twig', ['reference' => null]);
            }
            if ($guard->isExpired($startedAt)) {
                $form->addError(new FormError('Le formulaire a expiré. Rechargez la page puis recommencez.'));
            } elseif ($guard->isSpam($honeypot, $startedAt)) {
                $form->addError(new FormError('Merci de vérifier le formulaire avant de l’envoyer.'));
            } elseif ($form->isValid()) {
                $stored = $this->storeDocuments($dossier, [
                    DerogationDocumentKind::PassportIdentity->value => $form->get('passportIdentityFile')->getData(),
                    DerogationDocumentKind::PassportEntry->value => $form->get('passportEntryFile')->getData(),
                    DerogationDocumentKind::Enrollment->value => $form->get('enrollmentFile')->getData(),
                    DerogationDocumentKind::Lease->value => $form->get('leaseFile')->getData(),
                    DerogationDocumentKind::SupportLetter->value => $form->get('supportLetterFile')->getData(),
                ]);
                if ($stored === null) {
                    $form->addError(new FormError('Les pièces n’ont pas pu être enregistrées. Réessayez.'));
                } else {
                    $dossier->setReference($this->nextReference($requests));
                    $dossier->setConsentAt(new \DateTimeImmutable());
                    $entityManager->persist($dossier);
                    $entityManager->flush();
                    $this->notifyEmbassy($dossier, $settings, $mailer);
                    $auditLogger->log('derogation.received', 'derogation#'.$dossier->getId(), $dossier->getReference());
                    $request->getSession()->set('derogation_reference', $dossier->getReference());

                    return $this->redirectToRoute('derogation_sent');
                }
            }
        }

        return $this->render('derogation/request.html.twig', [
            'form' => $form,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['L’Ambassade', 'embassy_index'],
                ['Dérogation', null],
            ],
        ]);
    }

    #[Route('/etudiants/derogation-titre-de-sejour/recue', name: 'derogation_sent')]
    public function sent(Request $request): Response
    {
        $reference = $request->getSession()->get('derogation_reference');
        if (!is_string($reference) || $reference === '') {
            return $this->redirectToRoute('derogation_request');
        }

        return $this->render('derogation/sent.html.twig', [
            'reference' => $reference,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['L’Ambassade', 'embassy_index'],
                ['Dérogation', 'derogation_request'],
                ['Demande reçue', null],
            ],
        ]);
    }

    #[Route('/admin/derogations/pieces/{filename}', name: 'admin_derogation_file', requirements: ['filename' => '[a-f0-9]{32}\.(pdf|jpe?g|png|webp)'])]
    public function document(string $filename, DerogationDocumentRepository $documents): BinaryFileResponse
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

    private function nextReference(DerogationRequestRepository $requests): string
    {
        do {
            $reference = sprintf('DER-%s-%s', date('Y'), strtoupper(bin2hex(random_bytes(3))));
        } while ($requests->findOneBy(['reference' => $reference]) !== null);

        return $reference;
    }

    /**
     * @param array<string, mixed> $uploads
     *
     * @return list<string>|null
     */
    private function storeDocuments(DerogationRequest $dossier, array $uploads): ?array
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
                $kind = DerogationDocumentKind::tryFrom((string) $kindValue);
                if (!$kind instanceof DerogationDocumentKind || !$file instanceof UploadedFile || !$file->isValid()) {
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
                $document = new DerogationDocument();
                $document->setStoredName($name);
                $document->setOriginalName(mb_substr($original, 0, 180));
                $document->setMimeType($mime);
                $document->setKind($kind);
                $dossier->addDocument($document);
            }
        } catch (\Throwable) {
            $this->discard($stored);

            return null;
        }

        if (count($stored) !== 5) {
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

    private function notifyEmbassy(DerogationRequest $dossier, SiteSettings $settings, MailerInterface $mailer): void
    {
        $copy = trim($settings->get('notification_email'));
        if ($copy === '' || filter_var($copy, FILTER_VALIDATE_EMAIL) === false) {
            return;
        }

        $email = (new Email())
            ->from(sprintf('%s <%s>', $this->fromName, $this->fromAddress))
            ->to($copy)
            ->replyTo($dossier->getEmail())
            ->subject('Dérogation titre de séjour : '.$dossier->getReference())
            ->text(implode("\n", [
                'Une demande de dérogation a été déposée depuis le site.',
                'Référence : '.$dossier->getReference(),
                'Type : '.$dossier->getKind()->label(),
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
