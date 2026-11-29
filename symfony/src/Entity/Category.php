<?php

namespace App\Entity;


// Main entity for category data.
use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Article::class)]
    private Collection $articles;

    // Initialize the Category object and its default values.
    public function __construct()
    {
        $this->articles = new ArrayCollection();
    }

    // Return the articles value.
    public function getArticles(): Collection
    {
        return $this->articles;
    }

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
