<?php

namespace App\Entity;

use App\Repository\SalonRepository;
use Doctrine\DBAL\Types\Types; // Import nécessaire pour le type TEXT
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: SalonRepository::class)]
#[ORM\Table(name: 'salons')]
class Salon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    // 💡 AJOUT : La propriété description
    // Si ta colonne en BDD s'appelle différemment, ajoute (name: "le_nom_sql")
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'salon', targetEntity: Publication::class)]
    private Collection $publications;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $avatar = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $banner = null;



    public function __construct()
    {
        $this->publications = new ArrayCollection();
    }

    // --- Getters et Setters ---

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }

    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }

    // 💡 AJOUT : Les méthodes pour accéder à la description
    public function getDescription(): ?string 
    { 
        return $this->description; 
    }

    public function setDescription(?string $description): self 
    { 
        $this->description = $description; 
        return $this; 
    }

    /**
     * @return Collection<int, Publication>
     */
    public function getPublications(): Collection
    {
        return $this->publications;
    }

    public function addPublication(Publication $publication): static
    {
        if (!$this->publications->contains($publication)) {
            $this->publications->add($publication);
            $publication->setSalon($this); // Relie la publication à ce salon
        }

        return $this;
    }

    public function removePublication(Publication $publication): static
    {
        if ($this->publications->removeElement($publication)) {
            // Dé-relie la publication si elle appartenait à ce salon
            if ($publication->getSalon() === $this) {
                $publication->setSalon(null);
            }
        }

        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): static
    {
        $this->avatar = $avatar;
        return $this;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function setBanner(?string $banner): static
    {
        $this->banner = $banner;
        return $this;
    }
}