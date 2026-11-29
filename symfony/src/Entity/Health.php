<?php

namespace App\Entity;


// Main entity for health data.
use App\Repository\HealthRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HealthRepository::class)]
class Health
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $reminderDate = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $practitioner = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentary = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Horse $horse = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?HealthType $healthType = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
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

    // Return the reminderDate value.
    public function getReminderDate(): ?\DateTime
    {
        return $this->reminderDate;
    }

    // Update the reminderDate value.
    public function setReminderDate(?\DateTime $reminderDate): static
    {
        $this->reminderDate = $reminderDate;

        return $this;
    }

    // Return the practitioner value.
    public function getPractitioner(): ?string
    {
        return $this->practitioner;
    }

    // Update the practitioner value.
    public function setPractitioner(?string $practitioner): static
    {
        $this->practitioner = $practitioner;

        return $this;
    }

    // Return the commentary value.
    public function getCommentary(): ?string
    {
        return $this->commentary;
    }

    // Update the commentary value.
    public function setCommentary(?string $commentary): static
    {
        $this->commentary = $commentary;

        return $this;
    }

    // Return the horse value.
    public function getHorse(): ?Horse
    {
        return $this->horse;
    }

    // Update the horse value.
    public function setHorse(?Horse $horse): static
    {
        $this->horse = $horse;

        return $this;
    }

    // Return the healthType value.
    public function getHealthType(): ?HealthType
    {
        return $this->healthType;
    }

    // Update the healthType value.
    public function setHealthType(?HealthType $healthType): static
    {
        $this->healthType = $healthType;

        return $this;
    }
}
