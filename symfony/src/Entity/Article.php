<?php

namespace App\Entity;


// Main entity for article data.
use App\Repository\ArticleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleRepository::class)]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'articles')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Category $category = null;

    /**
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'article', orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $images;

    /**
     * @var Collection<int, Comment>
     */
    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'article', orphanRemoval: true)]
    private Collection $comments;

    /**
     * @var Collection<int, Like>
     */
    #[ORM\OneToMany(targetEntity: Like::class, mappedBy: 'article', orphanRemoval: true)]
    private Collection $likes;

    // Initialize the Article object and its default values.
    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->comments = new ArrayCollection();
        $this->likes = new ArrayCollection();
    }

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }

    // Return the title value.
    public function getTitle(): ?string
    {
        return $this->title;
    }

    // Update the title value.
    public function setTitle(string $title): static
    {
        $this->title = $title;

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

    // Return the category value.
    public function getCategory(): ?Category
    {
        return $this->category;
    }

    // Update the category value.
    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    // Add the item to the related collection.
    public function addImage(Image $image): static
    {
        // Check this condition before continuing.
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setArticle($this);
        }

        return $this;
    }

    // Remove the item from the related collection.
    public function removeImage(Image $image): static
    {
        // Check this condition before continuing.
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getArticle() === $this) {
                $image->setArticle(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Comment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    // Add the item to the related collection.
    public function addComment(Comment $comment): static
    {
        // Check this condition before continuing.
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setArticle($this);
        }

        return $this;
    }

    // Remove the item from the related collection.
    public function removeComment(Comment $comment): static
    {
        // Check this condition before continuing.
        if ($this->comments->removeElement($comment)) {
            // set the owning side to null (unless already changed)
            if ($comment->getArticle() === $this) {
                $comment->setArticle(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Like>
     */
    public function getLikes(): Collection
    {
        return $this->likes;
    }

    // Add the item to the related collection.
    public function addLike(Like $like): static
    {
        // Check this condition before continuing.
        if (!$this->likes->contains($like)) {
            $this->likes->add($like);
            $like->setArticle($this);
        }

        return $this;
    }

    // Remove the item from the related collection.
    public function removeLike(Like $like): static
    {
        // Check this condition before continuing.
        if ($this->likes->removeElement($like)) {
            // set the owning side to null (unless already changed)
            if ($like->getArticle() === $this) {
                $like->setArticle(null);
            }
        }

        return $this;
    }
}
