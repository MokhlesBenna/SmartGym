<?php

namespace App\Entity;

use App\Repository\PaiementRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Abonne;
use App\Entity\Abonnement;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PaiementRepository::class)]
class Paiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Abonne::class, inversedBy: 'paiements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'L\'abonné est obligatoire.')]
    private ?Abonne $abonne = null;

    #[ORM\ManyToOne(targetEntity: Abonnement::class, inversedBy: 'paiements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'L\'abonnement est obligatoire.')]
    private ?Abonnement $abonnement = null;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank(message: 'La date du paiement est obligatoire.')]
    #[Assert\Type(\DateTimeInterface::class)]
    private \DateTimeInterface $datePaiement;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank(message: 'Le montant est obligatoire.')]
    #[Assert\Positive(message: 'Le montant doit être strictement positif.')]
    private float $montant;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'La méthode de paiement est obligatoire.')]
    #[Assert\Length(max: 50)]
    private string $methode;

    public function __construct()
    {
        $this->datePaiement = new \DateTimeImmutable();
    }

    // Getters & Setters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAbonne(): ?Abonne
    {
        return $this->abonne;
    }

    public function setAbonne(?Abonne $abonne): static
    {
        $this->abonne = $abonne;
        return $this;
    }

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(?Abonnement $abonnement): static
    {
        $this->abonnement = $abonnement;
        return $this;
    }

    public function getDatePaiement(): \DateTimeInterface
    {
        return $this->datePaiement;
    }

    public function setDatePaiement(\DateTimeInterface $datePaiement): static
    {
        $this->datePaiement = $datePaiement;
        return $this;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;
        return $this;
    }

    public function getMethode(): string
    {
        return $this->methode;
    }

    public function setMethode(string $methode): static
    {
        $this->methode = $methode;
        return $this;
    }
}
