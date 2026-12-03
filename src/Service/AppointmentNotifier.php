<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Appointment;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class AppointmentNotifier
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly SiteSettings $settings,
        private readonly FrenchDate $dates,
        private readonly LoggerInterface $logger,
        private readonly string $fromAddress,
        private readonly string $fromName,
    ) {
    }

    public function sendReceived(Appointment $appointment): void
    {
        $this->send(
            $appointment,
            'Accusé de réception de votre demande de rendez-vous '.$appointment->getReference(),
            $this->body($appointment, 'Votre demande a bien été enregistrée. Elle ne vaut ni délivrance d’un document, ni validation de la démarche. Le service consulaire confirmera le créneau ou vous demandera un complément.'),
        );
    }

    public function sendConfirmed(Appointment $appointment): void
    {
        $this->send(
            $appointment,
            'Confirmation de rendez-vous '.$appointment->getReference(),
            $this->body($appointment, 'Votre rendez-vous est confirmé. Présentez-vous avec les pièces indiquées pour le motif choisi. Un retard important peut conduire le service à reporter la réception.'),
        );
    }

    public function sendCancelled(Appointment $appointment): void
    {
        $this->send(
            $appointment,
            'Annulation de la demande '.$appointment->getReference(),
            $this->body($appointment, 'Cette demande de rendez-vous est annulée. Le créneau peut être proposé à une autre personne. Vous pouvez déposer une nouvelle demande si la démarche est toujours nécessaire.'),
        );
    }

    private function body(Appointment $appointment, string $intro): string
    {
        $slot = $appointment->getSlot();
        $when = $slot?->getStartsAt() !== null && $slot->getEndsAt() !== null
            ? $this->dates->slot($slot)
            : 'Créneau à préciser';
        $reason = $appointment->getReason()?->getName() ?? 'Motif à préciser';

        return implode("\n\n", [
            'Bonjour '.$appointment->getFullName().',',
            $intro,
            'Référence : '.$appointment->getReference(),
            'Motif : '.$reason,
            'Créneau : '.$when,
            'Pour annuler en ligne, la demande doit encore occuper le créneau et le rendez-vous doit être dans plus de 24 heures. Utilisez la page de suivi avec cette référence et la même adresse électronique.',
            'Ambassade du Sénégal au Royaume du Maroc',
        ]);
    }

    private function send(Appointment $appointment, string $subject, string $text): void
    {
        if ($appointment->getEmail() === '') {
            return;
        }

        $email = (new Email())
            ->from(sprintf('%s <%s>', $this->fromName, $this->fromAddress))
            ->to($appointment->getEmail())
            ->subject($subject)
            ->text($text);

        $copy = trim($this->settings->get('notification_email'));
        if ($copy !== '' && filter_var($copy, FILTER_VALIDATE_EMAIL)) {
            $email->bcc($copy);
        }

        try {
            $this->mailer->send($email);
        } catch (\Throwable $exception) {
            $this->logger->error('Notification de rendez-vous non envoyée.', ['exception' => $exception]);
        }
    }
}
