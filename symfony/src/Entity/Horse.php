<?php

namespace App\Entity;


// Main entity for horse data.
use App\Repository\HorseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HorseRepository::class)]
class Horse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $breed = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $coat = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $gender = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $birthdate = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $size = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $status = null;

    #[ORM\OneToOne(mappedBy: 'horse')]
    private ?HorseImage $image = null;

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

    // Return the breed value.
    public function getBreed(): ?string
    {
        return $this->breed;
    }

    // Update the breed value.
    public function setBreed(?string $breed): static
    {
        $this->breed = $breed;

        return $this;
    }

    // Return the coat value.
    public function getCoat(): ?string
    {
        return $this->coat;
    }

    // Update the coat value.
    public function setCoat(?string $coat): static
    {
        $this->coat = $coat;

        return $this;
    }

    // Return the gender value.
    public function getGender(): ?string
    {
        return $this->gender;
    }

    // Update the gender value.
    public function setGender(?string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    // Return the birthdate value.
    public function getBirthdate(): ?\DateTime
    {
        return $this->birthdate;
    }

    // Update the birthdate value.
    public function setBirthdate(?\DateTime $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    // Return the size value.
    public function getSize(): ?string
    {
        return $this->size;
    }

    // Update the size value.
    public function setSize(?string $size): static
    {
        $this->size = $size;

        return $this;
    }

    // Return the status value.
    public function getStatus(): ?string
    {
        return $this->status;
    }

    // Update the status value.
    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    // Return the image value.
    public function getImage(): ?HorseImage
    {
        return $this->image;
    }
}
