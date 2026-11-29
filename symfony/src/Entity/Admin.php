<?php

namespace App\Entity;


// Main entity for admin data.
use App\Repository\AdminRepository;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminRepository::class)]
#[ORM\Table(name: '`admin`')]
class Admin implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    private ?string $pseudo = null;

    // Return the id value.
    public function getId(): ?int
    {
        return $this->id;
    }


    // Return the userIdentifier value.
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    // Return the roles value.
    public function getRoles(): array
    {
        return ['ROLE_ADMIN'];
    }

    // Handle the erase credentials operation.
    public function eraseCredentials(): void
    {
    }

    // Return the email value.
    public function getEmail(): ?string
    {
        return $this->email;
    }

    // Update the email value.
    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    // Return the password value.
    public function getPassword(): ?string
    {
        return $this->password;
    }

    // Update the password value.
    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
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
}
