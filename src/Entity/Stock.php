<?php

namespace App\Entity;

use App\Repository\StockRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Entity\Produit;

#[ORM\Entity(repositoryClass: StockRepository::class)]
class Stock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire')]
    #[Assert\Length(max: 150)]
    private string $nom;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'La catégorie est obligatoire')]
    #[Assert\Length(max: 100)]
    private string $categorie;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotNull(message: 'La quantité est obligatoire')]
    #[Assert\PositiveOrZero(message: 'La quantité doit être positive ou nulle')]
    private int $quantite;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotNull(message: 'Le seuil est obligatoire')]
    #[Assert\PositiveOrZero(message: 'Le seuil doit être positif ou nul')]
    private int $seuil;

    #[ORM\ManyToOne(targetEntity: Produit::class, inversedBy: 'stocks')]
#[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    #[Assert\NotNull(message: 'Le produit associé est obligatoire')]
    private ?Produit $produit = null;

    // Getters / Setters

    public function getId(): ?int { return $this->id; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getCategorie(): string { return $this->categorie; }
    public function setCategorie(string $categorie): static { $this->categorie = $categorie; return $this; }

    public function getQuantite(): int { return $this->quantite; }
    public function setQuantite(int $quantite): static { $this->quantite = $quantite; return $this; }

    public function getSeuil(): int { return $this->seuil; }
    public function setSeuil(int $seuil): static { $this->seuil = $seuil; return $this; }

    public function getProduit(): ?Produit { return $this->produit; }
    public function setProduit(?Produit $produit): static { $this->produit = $produit; return $this; }
}
