<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\ProcedureCategory;
use App\Enum\PublicationStatus;
use App\Repository\ConsularProcedureRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ConsularProcedureRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'procedure_slug_locale', columns: ['slug', 'locale'])]
#[UniqueEntity(fields: ['slug', 'locale'], message: 'Ce lien existe déjà pour cette langue.')]
class ConsularProcedure implements SluggableInterface
{
    use TimestampTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    private string $title = '';

    #[ORM\Column(length: 180)]
    private string $slug = '';

    #[ORM\Column(length: 8)]
    private string $locale = 'fr';

    #[ORM\Column(length: 32, enumType: ProcedureCategory::class)]
    private ProcedureCategory $category = ProcedureCategory::Other;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $purpose = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $audience = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $conditions = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $requiredDocuments = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $steps = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $submissionMode = '';

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $feesLabel = null;

    #[ORM\Column]
    private bool $feesConfirmed = false;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $delayLabel = null;

    #[ORM\Column]
    private bool $delayConfirmed = false;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    private string $contactService = '';

    #[ORM\Column]
    private int $position = 0;

    #[ORM\Column(length: 20, enumType: PublicationStatus::class)]
    private PublicationStatus $status = PublicationStatus::Draft;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = trim($title);
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
    }

    public function getCategory(): ProcedureCategory
    {
        return $this->category;
    }

    public function setCategory(ProcedureCategory $category): void
    {
        $this->category = $category;
    }

    public function getPurpose(): string
    {
        return $this->purpose;
    }

    public function setPurpose(string $purpose): void
    {
        $this->purpose = trim($purpose);
    }

    public function getAudience(): string
    {
        return $this->audience;
    }

    public function setAudience(string $audience): void
    {
        $this->audience = trim($audience);
    }

    public function getConditions(): string
    {
        return $this->conditions;
    }

    public function setConditions(string $conditions): void
    {
        $this->conditions = trim($conditions);
    }

    public function getRequiredDocuments(): string
    {
        return $this->requiredDocuments;
    }

    public function setRequiredDocuments(string $requiredDocuments): void
    {
        $this->requiredDocuments = trim($requiredDocuments);
    }

    public function getSteps(): string
    {
        return $this->steps;
    }

    public function setSteps(string $steps): void
    {
        $this->steps = trim($steps);
    }

    public function getSubmissionMode(): string
    {
        return $this->submissionMode;
    }

    public function setSubmissionMode(string $submissionMode): void
    {
        $this->submissionMode = trim($submissionMode);
    }

    public function getFeesLabel(): ?string
    {
        return $this->feesLabel;
    }

    public function setFeesLabel(?string $feesLabel): void
    {
        $this->feesLabel = $feesLabel !== null ? trim($feesLabel) : null;
    }

    public function isFeesConfirmed(): bool
    {
        return $this->feesConfirmed;
    }

    public function setFeesConfirmed(bool $feesConfirmed): void
    {
        $this->feesConfirmed = $feesConfirmed;
    }

    public function getDelayLabel(): ?string
    {
        return $this->delayLabel;
    }

    public function setDelayLabel(?string $delayLabel): void
    {
        $this->delayLabel = $delayLabel !== null ? trim($delayLabel) : null;
    }

    public function isDelayConfirmed(): bool
    {
        return $this->delayConfirmed;
    }

    public function setDelayConfirmed(bool $delayConfirmed): void
    {
        $this->delayConfirmed = $delayConfirmed;
    }

    public function getContactService(): string
    {
        return $this->contactService;
    }

    public function setContactService(string $contactService): void
    {
        $this->contactService = trim($contactService);
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    public function getStatus(): PublicationStatus
    {
        return $this->status;
    }

    public function setStatus(PublicationStatus $status): void
    {
        $this->status = $status;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeImmutable $publishedAt): void
    {
        $this->publishedAt = $publishedAt;
    }

    public function showsFees(): bool
    {
        return $this->feesConfirmed && $this->feesLabel !== null && $this->feesLabel !== '';
    }

    public function showsDelay(): bool
    {
        return $this->delayConfirmed && $this->delayLabel !== null && $this->delayLabel !== '';
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
