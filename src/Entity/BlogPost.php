<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampTrait;
use App\Enum\PublicationStatus;
use App\Repository\BlogPostRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: BlogPostRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'blog_slug_locale', columns: ['slug', 'locale'])]
#[UniqueEntity(fields: ['slug', 'locale'], message: 'Ce lien existe déjà pour cette langue.')]
class BlogPost implements SluggableInterface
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

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $excerpt = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private string $content = '';

    #[ORM\Column(length: 120)]
    #[Assert\Length(max: 120)]
    private string $authorName = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverFileName = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255)]
    private string $coverAlt = '';

    #[ORM\Column(length: 20, enumType: PublicationStatus::class)]
    private PublicationStatus $status = PublicationStatus::Draft;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    /** @var Collection<int, BlogMedia> */
    #[ORM\OneToMany(mappedBy: 'post', targetEntity: BlogMedia::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC', 'id' => 'ASC'])]
    private Collection $media;

    public function __construct()
    {
        $this->media = new ArrayCollection();
    }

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

    public function getExcerpt(): string
    {
        return $this->excerpt;
    }

    public function setExcerpt(string $excerpt): void
    {
        $this->excerpt = trim($excerpt);
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = trim($content);
    }

    public function getAuthorName(): string
    {
        return $this->authorName;
    }

    public function setAuthorName(string $authorName): void
    {
        $this->authorName = trim($authorName);
    }

    public function getCoverFileName(): ?string
    {
        return $this->coverFileName;
    }

    public function setCoverFileName(?string $coverFileName): void
    {
        $coverFileName = $coverFileName !== null ? trim($coverFileName) : null;
        $this->coverFileName = $coverFileName === '' ? null : $coverFileName;
    }

    public function getCoverAlt(): string
    {
        return $this->coverAlt;
    }

    public function setCoverAlt(string $coverAlt): void
    {
        $this->coverAlt = trim($coverAlt);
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

    /** @return Collection<int, BlogMedia> */
    public function getMedia(): Collection
    {
        return $this->media;
    }

    public function addMedia(BlogMedia $media): void
    {
        if ($this->media->contains($media)) {
            return;
        }
        if ($media->getPosition() === 0) {
            $media->setPosition($this->media->count() + 1);
        }
        $this->media->add($media);
        $media->setPost($this);
    }

    public function removeMedia(BlogMedia $media): void
    {
        if ($this->media->removeElement($media) && $media->getPost() === $this) {
            $media->setPost(null);
        }
    }

    #[Assert\Callback]
    public function validateCover(ExecutionContextInterface $context): void
    {
        if ($this->coverFileName === null) {
            return;
        }

        $extension = strtolower(pathinfo($this->coverFileName, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $context->buildViolation('L’image de couverture doit être un fichier JPEG, PNG ou WebP.')
                ->atPath('coverFileName')
                ->addViolation();
        }
        if ($this->coverAlt === '') {
            $context->buildViolation('Le texte alternatif est obligatoire pour l’image de couverture.')
                ->atPath('coverAlt')
                ->addViolation();
        }
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
