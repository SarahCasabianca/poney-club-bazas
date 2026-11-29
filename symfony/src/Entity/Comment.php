<?php

namespace App\Entity;


// Main entity for comment data.
use App\Repository\CommentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CommentRepository::class)]
class Comment
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Merci d’indiquer un pseudo.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le pseudo doit faire au moins {{ limit }} caractères.', maxMessage: 'Le pseudo ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $pseudo = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Merci d’écrire un commentaire.')]
    #[Assert\Length(min: 3, max: 1000, minMessage: 'Le commentaire doit faire au moins {{ limit }} caractères.', maxMessage: 'Le commentaire ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'comments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }

    // Return the pseudo value.
    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }

    // Update the pseudo value.
    public function setPseudo(string $pseudo): static
    {
        $this->pseudo = $pseudo;

        return $this;
    }

    // Return the content value.
    public function getContent(): ?string
    {
        return $this->content;
    }

    // Update the content value.
    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    // Return the date value.
    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    // Update the date value.
    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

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
