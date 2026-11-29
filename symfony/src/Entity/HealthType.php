<?php

namespace App\Entity;


// Main entity for healthtype data.
use App\Repository\HealthTypeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HealthTypeRepository::class)]
class HealthType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }

    // Return the name value.
    public function getName(): ?string
    {
        return $this->name;
    }

    // Update the name value.
    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }
}
