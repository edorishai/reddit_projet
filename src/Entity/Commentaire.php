<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'commentaires')]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    private ?string $contenu = null;

    
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

#[ORM\ManyToOne(targetEntity: User::class)]
#[ORM\JoinColumn(name: "user_id", referencedColumnName: "id", nullable: false)] // 👈 On ajoute le "name" ici
private ?User $auteur = null;

#[ORM\ManyToOne(targetEntity: Publication::class, inversedBy: 'commentaires')]
#[ORM\JoinColumn(name: "publication_id", referencedColumnName: "id", nullable: false)] // 👈 Idem ici
private ?Publication $publication = null;
    public function __construct() {
        $this->createdAt = new \DateTimeImmutable();
    }

    // 💡 AJOUTS INDISPENSABLES POUR TWIG :
    public function getId(): ?int { return $this->id; }
    public function getContenu(): ?string { return $this->contenu; }
    public function setContenu(string $contenu): self { $this->contenu = $contenu; return $this; }
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function getAuteur(): ?User { return $this->auteur; }
    public function setAuteur(?User $auteur): self { $this->auteur = $auteur; return $this; }
    public function getPublication(): ?Publication { return $this->publication; }
    public function setPublication(?Publication $publication): self { $this->publication = $publication; return $this; }
}