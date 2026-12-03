<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\ContactMessage;
use App\Form\ContactRequestType;
use App\Repository\ContactMessageRepository;
use App\Service\AuditLogger;
use App\Service\FormGuard;
use App\Service\SiteSettings;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    public function __construct(
        #[Autowire(service: 'limiter.contact_form')]
        private readonly RateLimiterFactory $limiter,
        private readonly string $fromAddress,
        private readonly string $fromName,
    ) {
    }

    #[Route('/contact', name: 'contact')]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        FormGuard $guard,
        SiteSettings $settings,
        MailerInterface $mailer,
        AuditLogger $auditLogger,
    ): Response {
        $message = new ContactMessage();
        $form = $this->createForm(ContactRequestType::class, $message);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $limit = $this->limiter->create($request->getClientIp() ?? 'anonymous')->consume(1);
            if (!$limit->isAccepted()) {
                $this->addFlash('error', 'Trop de messages ont été envoyés. Réessayez dans quelques minutes.');

                return $this->redirectToRoute('contact');
            }

            $honeypot = (string) $form->get('website')->getData();
            $startedAt = (int) $form->get('startedAt')->getData();
            if (trim($honeypot) !== '') {
                return $this->render('contact/sent.html.twig');
            }
            if ($guard->isExpired($startedAt)) {
                $form->addError(new FormError('Le formulaire a expiré. Rechargez la page puis recommencez.'));
            } elseif ($guard->isSpam($honeypot, $startedAt)) {
                $form->addError(new FormError('Merci de vérifier votre message avant de l’envoyer.'));
            } elseif ($form->isValid()) {
                $entityManager->persist($message);
                $entityManager->flush();
                $this->notifyEmbassy($message, $settings, $mailer);
                $auditLogger->log('contact.received', 'message#'.$message->getId(), 'Message de contact enregistré');

                return $this->render('contact/sent.html.twig');
            }
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form,
            'breadcrumb' => [
                ['Accueil', 'home'],
                ['Contact', null],
            ],
        ]);
    }

    private function notifyEmbassy(ContactMessage $message, SiteSettings $settings, MailerInterface $mailer): void
    {
        $copy = trim($settings->get('notification_email'));
        if ($copy === '' || filter_var($copy, FILTER_VALIDATE_EMAIL) === false) {
            return;
        }

        $email = (new Email())
            ->from(sprintf('%s <%s>', $this->fromName, $this->fromAddress))
            ->to($copy)
            ->replyTo($message->getEmail())
            ->subject('Message du site : '.$message->getSubject())
            ->text(implode("\n\n", [
                'Un message a été déposé depuis le formulaire de contact.',
                'Nom : '.$message->getName(),
                'Courriel : '.$message->getEmail(),
                'Objet : '.$message->getSubject(),
                $message->getMessage(),
            ]));

        try {
            $mailer->send($email);
        } catch (\Throwable) {
        }
    }
}
