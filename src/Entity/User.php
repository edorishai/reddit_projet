<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: 'App\Repository\UserRepository')]
#[ORM\Table(name: 'users')] // On précise le nom de ta table SQL
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $pseudo = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(name: "avatar_url", length: 255, nullable: true)]
private ?string $avatarUrl = null;

public function getAvatarUrl(): ?string { 
    return $this->avatarUrl; 
}

public function setAvatarUrl(?string $avatarUrl): self { 
    $this->avatarUrl = $avatarUrl; 
    return $this; 
}

    // Symfony a besoin de cette méthode pour la sécurité
    public function getRoles(): array
    {
        // On retourne ROLE_USER par défaut, tu pourras lier ça à ta table roles plus tard
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        // Si tu stockes des données temporaires sensibles, efface-les ici
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email; // On se connecte avec l'email
    }

    public function getId(): ?int { return $this->id; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(string $pseudo): self { $this->pseudo = $pseudo; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
}