<?php

namespace App\Entity;


// FEATURE:COMMENTS (3/10) - one visitor comment on an article (table comment) -> read back by BlogController::show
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

    // Name typed by the visitor. The Assert rules run on $form->isValid() and their messages appear under the field.
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Merci d’indiquer un pseudo.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le pseudo doit faire au moins {{ limit }} caractères.', maxMessage: 'Le pseudo ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $pseudo = null;

    // Comment text (TEXT column), 3 to 1000 characters.
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Merci d’écrire un commentaire.')]
    #[Assert\Length(min: 3, max: 1000, minMessage: 'Le commentaire doit faire au moins {{ limit }} caractères.', maxMessage: 'Le commentaire ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $content = null;

    // Publication date, set by the server in BlogController::show.
    #[ORM\Column]
    private ?\DateTime $date = null;

    // ManyToOne to Article (owning side, column article_id). Inverse side: Article::$comments.
    // onDelete CASCADE: deleting an article deletes its comments.
    #[ORM\ManyToOne(inversedBy: 'comments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): static
    {
        $this->pseudo = $pseudo;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getArticle(): ?Article
    {
        return $this->article;
    }

    public function setArticle(?Article $article): static
    {
        $this->article = $article;

        return $this;
    }
}
