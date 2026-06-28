<?php

namespace App\Entity;

use App\Repository\MenuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MenuRepository::class)]
class Menu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $entree = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $plat = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $accompagnement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $boisson = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $dessert = null;

    #[ORM\Column(nullable: true)]
    private ?float $prix = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'menus')]
    private ?Snack $snack = null;

    /**
     * @var Collection<int, Avis>
     */
    #[ORM\OneToMany(targetEntity: Avis::class, mappedBy: 'menu')]
    private Collection $avis;

    public function __construct()
    {
        $this->avis = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntree(): ?string
    {
        return $this->entree;
    }

    public function setEntree(?string $entree): static
    {
        $this->entree = $entree;

        return $this;
    }

    public function getPlat(): ?string
    {
        return $this->plat;
    }

    public function setPlat(?string $plat): static
    {
        $this->plat = $plat;

        return $this;
    }

    public function getAccompagnement(): ?string
    {
        return $this->accompagnement;
    }

    public function setAccompagnement(?string $accompagnement): static
    {
        $this->accompagnement = $accompagnement;

        return $this;
    }

    public function getBoisson(): ?string
    {
        return $this->boisson;
    }

    public function setBoisson(?string $boisson): static
    {
        $this->boisson = $boisson;

        return $this;
    }

    public function getDessert(): ?string
    {
        return $this->dessert;
    }

    public function setDessert(?string $dessert): static
    {
        $this->dessert = $dessert;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(?float $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getSnack(): ?Snack
    {
        return $this->snack;
    }

    public function setSnack(?Snack $snack): static
    {
        $this->snack = $snack;

        return $this;
    }

    /**
     * @return Collection<int, Avis>
     */
    public function getAvis(): Collection
    {
        return $this->avis;
    }

    public function addAvi(Avis $avi): static
    {
        if (!$this->avis->contains($avi)) {
            $this->avis->add($avi);
            $avi->setMenu($this);
        }

        return $this;
    }

    public function removeAvi(Avis $avi): static
    {
        if ($this->avis->removeElement($avi)) {
            // set the owning side to null (unless already changed)
            if ($avi->getMenu() === $this) {
                $avi->setMenu(null);
            }
        }

        return $this;
    }
}
