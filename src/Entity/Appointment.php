<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\AppointmentStatus;
use App\Repository\AppointmentRepository;
use App\Validator\SlotAvailable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AppointmentRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'appointment_reference', columns: ['reference'])]
#[UniqueEntity(fields: ['reference'], message: 'Cette référence existe déjà.')]
#[SlotAvailable]
class Appointment
{
    use TimestampTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 32)]
    private string $reference = '';

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?AppointmentReason $reason = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un créneau.')]
    private ?TimeSlot $slot = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Indiquez votre prénom.')]
    #[Assert\Length(max: 80)]
    private string $firstName = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Indiquez votre nom.')]
    #[Assert\Length(max: 80)]
    private string $lastName = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Indiquez votre adresse électronique.')]
    #[Assert\Email(message: 'Indiquez une adresse électronique valide.')]
    private string $email = '';

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Indiquez un numéro de téléphone.')]
    #[Assert\Length(min: 8, max: 30)]
    #[Assert\Regex(pattern: '/^[0-9 +\-().]{8,30}$/', message: 'Indiquez un numéro de téléphone valide.')]
    private string $phone = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 500)]
    private ?string $complement = null;

    #[ORM\Column]
    #[Assert\IsTrue(message: 'Vous devez accepter la notice de confidentialité.')]
    private bool $privacyAccepted = false;

    #[ORM\Column(length: 20, enumType: AppointmentStatus::class)]
    private AppointmentStatus $status = AppointmentStatus::Pending;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 1000)]
    private ?string $adminNote = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function setReference(string $reference): void
    {
        $this->reference = $reference;
    }

    public function getReason(): ?AppointmentReason
    {
        return $this->reason;
    }

    public function setReason(?AppointmentReason $reason): void
    {
        $this->reason = $reason;
    }

    public function getSlot(): ?TimeSlot
    {
        return $this->slot;
    }

    public function setSlot(?TimeSlot $slot): void
    {
        $this->slot = $slot;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = trim($firstName);
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = trim($lastName);
    }

    public function getFullName(): string
    {
        return trim($this->firstName.' '.$this->lastName);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = mb_strtolower(trim($email));
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = trim($phone);
    }

    public function getComplement(): ?string
    {
        return $this->complement;
    }

    public function setComplement(?string $complement): void
    {
        $complement = $complement !== null ? trim($complement) : null;
        $this->complement = $complement === '' ? null : $complement;
    }

    public function isPrivacyAccepted(): bool
    {
        return $this->privacyAccepted;
    }

    public function setPrivacyAccepted(bool $privacyAccepted): void
    {
        $this->privacyAccepted = $privacyAccepted;
    }

    public function getStatus(): AppointmentStatus
    {
        return $this->status;
    }

    public function setStatus(AppointmentStatus $status): void
    {
        $this->status = $status;
    }

    public function getAdminNote(): ?string
    {
        return $this->adminNote;
    }

    public function setAdminNote(?string $adminNote): void
    {
        $this->adminNote = $adminNote !== null ? trim($adminNote) : null;
    }

    public function canBeCancelledByApplicant(\DateTimeInterface $now): bool
    {
        $start = $this->slot?->getStartsAt();
        if ($start === null || !$this->status->occupiesSlot()) {
            return false;
        }

        $limit = \DateTimeImmutable::createFromInterface($now)->modify('+24 hours');

        return $start > $limit;
    }

    public function __toString(): string
    {
        return $this->reference !== '' ? $this->reference : 'Demande de rendez-vous';
    }
}
