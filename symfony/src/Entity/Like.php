<?php

namespace App\Entity;


// FEATURE:LIKE_BUTTON (6/8) - one row = one like of one article by one browser session -> JSON answer read by public/js/app.js
// The table name is quoted because LIKE is a reserved SQL word. The unique constraint forbids two likes per session in the database.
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

    // PHP session id of the visitor who liked (no user account on the public site).
    #[ORM\Column(length: 191)]
    private ?string $sessionId = null;

    // Set by the server in BlogController::like.
    #[ORM\Column]
    private ?\DateTime $date = null;

    // ManyToOne to Article (owning side, column article_id). Inverse side: Article::$likes.
    // onDelete CASCADE: deleting an article deletes its likes.
    #[ORM\ManyToOne(inversedBy: 'likes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    public function setSessionId(string $sessionId): static
    {
        $this->sessionId = $sessionId;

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
