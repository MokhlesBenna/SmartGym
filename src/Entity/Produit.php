<?php

namespace App\Entity;

use App\Repository\ProduitRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProduitRepository::class)]
class Produit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom du produit est obligatoire.')]
    #[Assert\Length(max: 100)]
    private string $nom;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank(message: 'Le prix d\'achat est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le prix d\'achat doit être positif ou nul.')]
    private float $prixAchat;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank(message: 'Le prix de vente est obligatoire.')]
    #[Assert\Positive(message: 'Le prix de vente doit être strictement positif.')]
    private float $prixVente;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'La catégorie est obligatoire.')]
    #[Assert\Length(max: 50)]
    private string $categorie;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: Stock::class, orphanRemoval: true)]
    private Collection $stocks;

    public function __construct()
    {
        $this->stocks = new ArrayCollection();
    }

    public function getId(): ?int 
    {
        return $this->id;
    }

    public function getNom(): string 
    {
        return $this->nom;
    }

    public function setNom(string $nom): static 
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrixAchat(): float 
    {
        return $this->prixAchat;
    }

    public function setPrixAchat(float $prixAchat): static 
    {
        $this->prixAchat = $prixAchat;
        return $this;
    }

    public function getPrixVente(): float 
    {
        return $this->prixVente;
    }

    public function setPrixVente(float $prixVente): static 
    {
        $this->prixVente = $prixVente;
        return $this;
    }

    public function getCategorie(): string 
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static 
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getDescription(): ?string 
    {
        return $this->description;
    }

    public function setDescription(?string $description): static 
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @return Collection<int, Stock>
     */
    public function getStocks(): Collection 
    {
        return $this->stocks;
    }

    public function addStock(Stock $stock): static 
    {
        if (!$this->stocks->contains($stock)) {
            $this->stocks[] = $stock;
            $stock->setProduit($this);
        }
        return $this;
    }

    public function removeStock(Stock $stock): static 
    {
        if ($this->stocks->removeElement($stock)) {
            if ($stock->getProduit() === $this) {
                $stock->setProduit(null);
            }
        }
        return $this;
    }
}
