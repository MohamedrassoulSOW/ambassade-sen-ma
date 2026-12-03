<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\TimeSlotRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TimeSlotRepository::class)]
#[ORM\Index(name: 'slot_starts_at', columns: ['starts_at'])]
class TimeSlot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $startsAt = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $endsAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?AppointmentReason $reason = null;

    #[ORM\Column]
    #[Assert\Positive]
    private int $capacity = 1;

    #[ORM\Column]
    private bool $blocked = false;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $blockReason = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartsAt(): ?\DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(?\DateTimeImmutable $startsAt): void
    {
        $this->startsAt = $startsAt;
    }

    public function getEndsAt(): ?\DateTimeImmutable
    {
        return $this->endsAt;
    }

    public function setEndsAt(?\DateTimeImmutable $endsAt): void
    {
        $this->endsAt = $endsAt;
    }

    public function getReason(): ?AppointmentReason
    {
        return $this->reason;
    }

    public function setReason(?AppointmentReason $reason): void
    {
        $this->reason = $reason;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): void
    {
        $this->capacity = $capacity;
    }

    public function isBlocked(): bool
    {
        return $this->blocked;
    }

    public function setBlocked(bool $blocked): void
    {
        $this->blocked = $blocked;
    }

    public function getBlockReason(): ?string
    {
        return $this->blockReason;
    }

    public function setBlockReason(?string $blockReason): void
    {
        $this->blockReason = $blockReason !== null ? trim($blockReason) : null;
    }

    #[Assert\Callback]
    public function validateInterval(ExecutionContextInterface $context): void
    {
        if ($this->startsAt !== null && $this->endsAt !== null && $this->endsAt <= $this->startsAt) {
            $context->buildViolation('L’heure de fin doit être postérieure à l’heure de début.')
                ->atPath('endsAt')
                ->addViolation();
        }
    }

    public function __toString(): string
    {
        if ($this->startsAt === null || $this->endsAt === null) {
            return 'Créneau';
        }

        return $this->startsAt->format('d/m/Y H:i').' – '.$this->endsAt->format('H:i');
    }
}
