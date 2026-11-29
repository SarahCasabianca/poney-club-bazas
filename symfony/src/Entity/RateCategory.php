<?php

namespace App\Entity;


// Main entity for ratecategory data.
use App\Repository\RateCategoryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: RateCategoryRepository::class)]
class RateCategory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note = null;

    #[ORM\Column]
    private ?int $position = null;
    /**
    * @var Collection<int, Rate>
    */
    #[ORM\OneToMany(targetEntity: Rate::class, mappedBy: 'category')]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $rates;
    
    // Initialize the RateCategory object and its default values.
    public function __construct()
    {
        $this->rates = new ArrayCollection();
    }
    
    /**
     * @return Collection<int, Rate>
     */
    public function getRates(): Collection
    {
        return $this->rates;
    }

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

    // Return the note value.
    public function getNote(): ?string
    {
        return $this->note;
    }

    // Update the note value.
    public function setNote(?string $note): static
    {
        $this->note = $note;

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
}
