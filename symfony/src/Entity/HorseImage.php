<?php

namespace App\Entity;


// Main entity for horseimage data.
use App\Repository\HorseImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HorseImageRepository::class)]
class HorseImage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $path = null;

    #[ORM\OneToOne(inversedBy: 'image')]
    #[ORM\JoinColumn(nullable: false, unique: true, onDelete: 'CASCADE')]
    private ?Horse $horse = null;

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

    // Return the horse value.
    public function getHorse(): ?Horse
    {
        return $this->horse;
    }

    // Update the horse value.
    public function setHorse(?Horse $horse): static
    {
        $this->horse = $horse;

        return $this;
    }
}
