<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\DiplomaLevel;
use App\Enum\DiplomaStatus;
use App\Repository\DiplomaRequestRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DiplomaRequestRepository::class)]
#[ORM\HasLifecycleCallbacks]
class DiplomaRequest
{
    use TimestampTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    private string $reference = '';

    #[ORM\Column(length: 20, enumType: DiplomaStatus::class)]
    private DiplomaStatus $status = DiplomaStatus::Received;

    #[ORM\Column(length: 20, enumType: DiplomaLevel::class)]
    private DiplomaLevel $level = DiplomaLevel::Licence;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Indiquez votre nom.')]
    #[Assert\Length(max: 80)]
    private string $lastName = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Indiquez votre prénom.')]
    #[Assert\Length(max: 80)]
    private string $firstName = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Indiquez votre adresse électronique.')]
    #[Assert\Email(message: 'Indiquez une adresse électronique valide.')]
    private string $email = '';

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Indiquez votre téléphone.')]
    #[Assert\Regex(pattern: '/^[0-9+().\s-]{8,30}$/', message: 'Indiquez un numéro de téléphone lisible.')]
    private string $phone = '';

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotBlank(message: 'Indiquez votre date de naissance.')]
    #[Assert\LessThan('today', message: 'Indiquez une date de naissance passée.')]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Indiquez le numéro du passeport.')]
    #[Assert\Regex(pattern: '/^[A-Za-z0-9][A-Za-z0-9\-]{4,19}$/', message: 'Indiquez le numéro tel qu’il figure sur le passeport.')]
    private string $passportNumber = '';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Indiquez votre ville de résidence au Maroc.')]
    #[Assert\Length(max: 120)]
    private string $city = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Indiquez l’intitulé du diplôme.')]
    #[Assert\Length(max: 180)]
    private string $diplomaTitle = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Indiquez l’établissement qui a délivré le diplôme.')]
    #[Assert\Length(max: 180)]
    private string $institution = '';

    #[ORM\Column]
    #[Assert\NotNull(message: 'Indiquez l’année d’obtention.')]
    #[Assert\Range(min: 1950, max: 2030, notInRangeMessage: 'Indiquez une année comprise entre {{ min }} et {{ max }}.')]
    private ?int $awardedYear = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Indiquez le pays de délivrance.')]
    #[Assert\Length(max: 80)]
    private string $country = 'Sénégal';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Décrivez votre demande.')]
    #[Assert\Length(min: 20, max: 3000, minMessage: 'La description doit contenir au moins {{ limit }} caractères.', maxMessage: 'La description ne peut pas dépasser {{ limit }} caractères.')]
    private string $message = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 3000)]
    private ?string $internalNote = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $consentAt = null;

    /** @var Collection<int, DiplomaDocument> */
    #[ORM\OneToMany(mappedBy: 'request', targetEntity: DiplomaDocument::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $documents;

    public function __construct()
    {
        $this->documents = new ArrayCollection();
    }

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

    public function getStatus(): DiplomaStatus
    {
        return $this->status;
    }

    public function setStatus(DiplomaStatus $status): void
    {
        $this->status = $status;
    }

    public function getLevel(): DiplomaLevel
    {
        return $this->level;
    }

    public function setLevel(DiplomaLevel $level): void
    {
        $this->level = $level;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = trim($lastName);
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = trim($firstName);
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

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): void
    {
        $this->birthDate = $birthDate;
    }

    public function getPassportNumber(): string
    {
        return $this->passportNumber;
    }

    public function setPassportNumber(string $passportNumber): void
    {
        $this->passportNumber = strtoupper(str_replace(' ', '', trim($passportNumber)));
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): void
    {
        $this->city = trim($city);
    }

    public function getDiplomaTitle(): string
    {
        return $this->diplomaTitle;
    }

    public function setDiplomaTitle(string $diplomaTitle): void
    {
        $this->diplomaTitle = trim($diplomaTitle);
    }

    public function getInstitution(): string
    {
        return $this->institution;
    }

    public function setInstitution(string $institution): void
    {
        $this->institution = trim($institution);
    }

    public function getAwardedYear(): ?int
    {
        return $this->awardedYear;
    }

    public function setAwardedYear(?int $awardedYear): void
    {
        $this->awardedYear = $awardedYear;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): void
    {
        $this->country = trim($country);
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = trim($message);
    }

    public function getInternalNote(): ?string
    {
        return $this->internalNote;
    }

    public function setInternalNote(?string $internalNote): void
    {
        $internalNote = $internalNote !== null ? trim($internalNote) : null;
        $this->internalNote = $internalNote === '' ? null : $internalNote;
    }

    public function getConsentAt(): ?\DateTimeImmutable
    {
        return $this->consentAt;
    }

    public function setConsentAt(?\DateTimeImmutable $consentAt): void
    {
        $this->consentAt = $consentAt;
    }

    /** @return Collection<int, DiplomaDocument> */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(DiplomaDocument $document): void
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setRequest($this);
        }
    }

    public function getDocumentCount(): int
    {
        return $this->documents->count();
    }

    public function __toString(): string
    {
        return $this->reference;
    }
}
