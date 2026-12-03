<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\DiplomaDocumentKind;
use App\Repository\DiplomaDocumentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DiplomaDocumentRepository::class)]
class DiplomaDocument
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'documents')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?DiplomaRequest $request = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    private string $storedName = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    private string $originalName = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    private string $mimeType = '';

    #[ORM\Column(length: 30, enumType: DiplomaDocumentKind::class)]
    private DiplomaDocumentKind $kind = DiplomaDocumentKind::Diploma;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequest(): ?DiplomaRequest
    {
        return $this->request;
    }

    public function setRequest(?DiplomaRequest $request): void
    {
        $this->request = $request;
    }

    public function getStoredName(): string
    {
        return $this->storedName;
    }

    public function setStoredName(string $storedName): void
    {
        $this->storedName = $storedName;
    }

    public function getOriginalName(): string
    {
        return $this->originalName;
    }

    public function setOriginalName(string $originalName): void
    {
        $this->originalName = $originalName;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function setMimeType(string $mimeType): void
    {
        $this->mimeType = $mimeType;
    }

    public function getKind(): DiplomaDocumentKind
    {
        return $this->kind;
    }

    public function setKind(DiplomaDocumentKind $kind): void
    {
        $this->kind = $kind;
    }

    public function __toString(): string
    {
        return $this->originalName;
    }
}
