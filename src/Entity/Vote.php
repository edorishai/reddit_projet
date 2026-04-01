<?php

namespace App\Entity;

use App\Repository\VoteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoteRepository::class)]
#[ORM\Table(name: 'votes')]
class Vote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // 💡 On précise bien le type SMALLINT pour matcher avec le "tinyint" de ton image
    #[ORM\Column(type: Types::SMALLINT, name: 'valeur')]
    private ?int $valeur = null;

    // 💡 J'ai retiré le "inversedBy" ici pour éviter une erreur, et ajouté le "targetEntity"
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Publication::class, inversedBy: 'votes')]
    #[ORM\JoinColumn(name: 'publication_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Publication $publication = null;


    // --- GETTERS & SETTERS ---

    public function getId(): ?int { return $this->id; }

    public function getValeur(): ?int { return $this->valeur; }
    public function setValeur(int $valeur): static { $this->valeur = $valeur; return $this; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }

    public function getPublication(): ?Publication { return $this->publication; }
    public function setPublication(?Publication $publication): static { $this->publication = $publication; return $this; }
}   