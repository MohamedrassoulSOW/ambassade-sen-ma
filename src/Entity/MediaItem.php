<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\MediaKind;
use App\Repository\MediaItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: MediaItemRepository::class)]
#[ORM\HasLifecycleCallbacks]
class MediaItem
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

    #[ORM\Column(length: 20, enumType: MediaKind::class)]
    private MediaKind $kind = MediaKind::Document;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255)]
    private string $altText = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $caption = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileName = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url(protocols: ['https'], requireTld: true)]
    private ?string $videoUrl = null;

    #[ORM\Column]
    private bool $published = false;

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

    public function getKind(): MediaKind
    {
        return $this->kind;
    }

    public function setKind(MediaKind $kind): void
    {
        $this->kind = $kind;
    }

    public function getAltText(): string
    {
        return $this->altText;
    }

    public function setAltText(string $altText): void
    {
        $this->altText = trim($altText);
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    public function setCaption(?string $caption): void
    {
        $this->caption = $caption !== null ? trim($caption) : null;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): void
    {
        $this->fileName = $fileName;
    }

    public function getVideoUrl(): ?string
    {
        return $this->videoUrl;
    }

    public function setVideoUrl(?string $videoUrl): void
    {
        $videoUrl = $videoUrl !== null ? trim($videoUrl) : null;
        $this->videoUrl = $videoUrl === '' ? null : $videoUrl;
    }

    public function isPublished(): bool
    {
        return $this->published;
    }

    public function setPublished(bool $published): void
    {
        $this->published = $published;
    }

    #[Assert\Callback]
    public function validateFile(ExecutionContextInterface $context): void
    {
        if ($this->kind === MediaKind::Photo && $this->altText === '') {
            $context->buildViolation('Le texte alternatif est obligatoire pour une photographie.')
                ->atPath('altText')
                ->addViolation();
        }

        if ($this->kind === MediaKind::Video && $this->videoUrl === null && ($this->fileName === null || $this->fileName === '')) {
            $context->buildViolation('Indiquez le lien HTTPS d’une vidéo déjà autorisée, ou déposez un fichier.')
                ->atPath('videoUrl')
                ->addViolation();
        }

        if ($this->kind !== MediaKind::Video && ($this->fileName === null || $this->fileName === '')) {
            $context->buildViolation('Déposez un fichier PDF, JPEG, PNG ou WebP.')
                ->atPath('fileName')
                ->addViolation();
        }
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
