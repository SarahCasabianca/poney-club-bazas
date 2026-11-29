<?php

namespace App\Entity;


// Main entity for like data.
use App\Repository\LikeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LikeRepository::class)]
#[ORM\Table(name: '`like`')]
#[ORM\UniqueConstraint(name: 'uq_like_article_session', columns: ['article_id', 'session_id'])]
class Like
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 191)]
    private ?string $sessionId = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'likes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }

    // Return the sessionId value.
    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    // Update the sessionId value.
    public function setSessionId(string $sessionId): static
    {
        $this->sessionId = $sessionId;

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
