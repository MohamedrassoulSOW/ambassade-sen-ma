<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Appointment;
use App\Entity\TimeSlot;
use App\Exception\SlotUnavailableException;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AppointmentBooker
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly AppointmentRepository $appointments,
        private readonly ReferenceGenerator $references,
    ) {
    }

    public function book(Appointment $appointment): void
    {
        $slot = $appointment->getSlot();
        if (!$slot instanceof TimeSlot || $slot->getId() === null) {
            throw new SlotUnavailableException('Choisissez un créneau ouvert.');
        }

        $this->entityManager->wrapInTransaction(function () use ($appointment, $slot): void {
            $this->entityManager->getConnection()->executeStatement(
                'UPDATE time_slot SET capacity = capacity WHERE id = ?',
                [$slot->getId()],
            );
            $locked = $this->entityManager->find(TimeSlot::class, $slot->getId());
            if (!$locked instanceof TimeSlot) {
                throw new SlotUnavailableException('Ce créneau n’existe plus.');
            }

            $startsAt = $locked->getStartsAt();
            if ($locked->isBlocked() || $startsAt === null || $startsAt <= new \DateTimeImmutable()) {
                throw new SlotUnavailableException('Ce créneau n’est plus disponible.');
            }

            $slotReason = $locked->getReason();
            $reason = $appointment->getReason();
            if ($slotReason !== null && ($reason === null || $slotReason->getId() !== $reason->getId())) {
                throw new SlotUnavailableException('Ce créneau ne correspond pas au motif choisi.');
            }

            if ($this->appointments->countOccupying($locked) >= $locked->getCapacity()) {
                throw new SlotUnavailableException('Ce créneau vient d’être réservé. Choisissez un autre horaire.');
            }

            $appointment->setSlot($locked);
            $appointment->setReference($this->references->generate());
            $this->entityManager->persist($appointment);
        });
    }
}
