<?php

namespace App\Entity;


// Main entity for rate data.
use App\Repository\RateRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RateRepository::class)]
class Rate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 2)]
    private ?string $price = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $position = null;

    #[ORM\ManyToOne(inversedBy: 'rates')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?RateCategory $category = null;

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

    // Return the price value.
    public function getPrice(): ?string
    {
        return $this->price;
    }

    // Update the price value.
    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }

    // Return the description value.
    public function getDescription(): ?string
    {
        return $this->description;
    }

    // Update the description value.
    public function setDescription(?string $description): static
    {
        $this->description = $description;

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

    // Return the category value.
    public function getCategory(): ?RateCategory
    {
        return $this->category;
    }

    // Update the category value.
    public function setCategory(?RateCategory $category): static
    {
        $this->category = $category;

        return $this;
    }
}
