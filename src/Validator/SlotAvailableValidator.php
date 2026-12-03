<?php

declare(strict_types=1);

namespace App\Validator;

use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class SlotAvailableValidator extends ConstraintValidator
{
    public function __construct(private readonly AppointmentRepository $appointments)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof SlotAvailable) {
            throw new UnexpectedTypeException($constraint, SlotAvailable::class);
        }

        if (!$value instanceof Appointment) {
            return;
        }

        $slot = $value->getSlot();
        if ($slot === null || !$value->getStatus()->occupiesSlot()) {
            return;
        }

        $startsAt = $slot->getStartsAt();
        if ($slot->isBlocked() || $startsAt === null || $startsAt <= new \DateTimeImmutable()) {
            $this->context->buildViolation($constraint->message)->atPath('slot')->addViolation();

            return;
        }

        $slotReason = $slot->getReason();
        $appointmentReason = $value->getReason();
        if ($slotReason !== null && $appointmentReason !== null && $slotReason->getId() !== $appointmentReason->getId()) {
            $this->context->buildViolation('Ce créneau ne correspond pas au motif choisi.')->atPath('slot')->addViolation();

            return;
        }

        if ($this->appointments->countOccupying($slot, $value) >= $slot->getCapacity()) {
            $this->context->buildViolation($constraint->message)->atPath('slot')->addViolation();
        }
    }
}
