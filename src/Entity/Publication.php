<?php

namespace App\Entity;

use App\Repository\PublicationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection; 
use Doctrine\Common\Collections\Collection;      

#[ORM\Entity(repositoryClass: PublicationRepository::class)]
#[ORM\Table(name: 'publications')]
class Publication
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $image_url = [];
    
    #[ORM\Column(name: 'created_at')]
    private ?\DateTimeImmutable $createdAt = null;

    // 💡 AJOUT : La colonne score pour matcher avec ta base de données
    #[ORM\Column(options: ['default' => 0])]
    private ?int $score = 0;

    #[ORM\ManyToOne(targetEntity: Salon::class)]
    #[ORM\JoinColumn(name: 'salon_id', referencedColumnName: 'id', nullable: false)]
    private ?Salon $salon = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: false)]
    private ?User $auteur = null;

    // --- RELATIONS ---

    // Votes
    #[ORM\OneToMany(mappedBy: 'publication', targetEntity: Vote::class, orphanRemoval: true)]
    private Collection $votes;

    // Commentaires
    #[ORM\OneToMany(mappedBy: 'publication', targetEntity: Commentaire::class, orphanRemoval: true)]
    private Collection $commentaires;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->image_url = [];
        $this->score = 0; // Initialisation du score à 0
        $this->votes = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
    }

    // --- GETTERS & SETTERS CLASSIQUES ---

    public function getId(): ?int { return $this->id; }
    
    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }
    
    public function getContenu(): ?string { return $this->contenu; }
    public function setContenu(string $contenu): static { $this->contenu = $contenu; return $this; }
    
    public function getImageUrl(): ?array { return $this->image_url; }
    public function setImageUrl(?array $image_url): static { $this->image_url = $image_url; return $this; }
    
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
    
    public function getSalon(): ?Salon { return $this->salon; }
    public function setSalon(?Salon $salon): static { $this->salon = $salon; return $this; }
    
    public function getAuteur(): ?User { return $this->auteur; }
    public function setAuteur(?User $auteur): static { $this->auteur = $auteur; return $this; }

    // 💡 Getter et Setter pour le Score (remplace l'ancienne boucle)
    public function getScore(): ?int { return $this->score; }
    public function setScore(int $score): static { $this->score = $score; return $this; }

    // --- GESTION DES COMMENTAIRES 💬 ---

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection 
    { 
        return $this->commentaires; 
    }

    // --- GESTION DES VOTES 💖🩶 ---

    /**
     * @return Collection<int, Vote>
     */
    public function getVotes(): Collection 
    { 
        return $this->votes; 
    }
}