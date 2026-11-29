<?php

namespace App\Entity;


// Main entity for image data.
use App\Repository\ImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ImageRepository::class)]
class Image
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $path = null;

    #[ORM\Column]
    private ?int $position = null;

    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }

    // Return the path value.
    public function getPath(): ?string
    {
        return $this->path;
    }

    // Update the path value.
    public function setPath(string $path): static
    {
        $this->path = $path;

        return $this;
    }

    // Return the position value.
    public function getPosition(): ?int
    {
        return $this->position;
    }

    // Update the position value.
    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    // Return the article value.
    public function getArticle(): ?Article
    {
        return $this->article;
    }

    // Update the article value.
    public function setArticle(?Article $article): static
    {
        $this->article = $article;

        return $this;
    }
}
