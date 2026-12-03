<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\BlogMediaKind;
use App\Repository\BlogMediaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: BlogMediaRepository::class)]
#[ORM\HasLifecycleCallbacks]
class BlogMedia
{
    use TimestampTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'media')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?BlogPost $post = null;

    #[ORM\Column(length: 20, enumType: BlogMediaKind::class)]
    private BlogMediaKind $kind = BlogMediaKind::Photo;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255)]
    private string $altText = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $caption = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileName = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[Assert\Url(protocols: ['https'], requireTld: true)]
    #[Assert\Length(max: 500)]
    private ?string $videoUrl = null;

    #[ORM\Column]
    private int $position = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPost(): ?BlogPost
    {
        return $this->post;
    }

    public function setPost(?BlogPost $post): void
    {
        $this->post = $post;
    }

    public function getKind(): BlogMediaKind
    {
        return $this->kind;
    }

    public function setKind(BlogMediaKind $kind): void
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
        $fileName = $fileName !== null ? trim($fileName) : null;
        $this->fileName = $fileName === '' ? null : $fileName;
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

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    #[Assert\Callback]
    public function validateFile(ExecutionContextInterface $context): void
    {
        $extension = strtolower(pathinfo((string) $this->fileName, PATHINFO_EXTENSION));
        $image = in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true);
        $videoFile = in_array($extension, ['mp4', 'webm'], true);

        if ($this->kind === BlogMediaKind::Photo) {
            if (!$image) {
                $context->buildViolation('Déposez une image JPEG, PNG ou WebP.')
                    ->atPath('fileName')
                    ->addViolation();
            }
            if ($this->altText === '') {
                $context->buildViolation('Le texte alternatif est obligatoire pour une image.')
                    ->atPath('altText')
                    ->addViolation();
            }
        }

        if ($this->kind === BlogMediaKind::Video && $this->videoUrl === null && !$videoFile) {
            $context->buildViolation('Déposez une vidéo MP4 ou WebM, ou indiquez un lien HTTPS YouTube ou Vimeo.')
                ->atPath('videoUrl')
                ->addViolation();
        }
    }

    public function __toString(): string
    {
        $label = $this->caption !== null && $this->caption !== '' ? $this->caption : $this->kind->label();

        return $this->kind->label().' — '.$label;
    }
}
