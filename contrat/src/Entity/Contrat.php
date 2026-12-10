<?php

namespace App\Entity;

use App\Repository\ContratRepository;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: ContratRepository::class)]
class Contrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\LessThanOrEqual("today UTC", message: "Date n est pa valable!")]
    private ?\DateTimeInterface $datesignature = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\LessThanOrEqual("today UTC", message: "Date n est pa valable!")]
    private ?\DateTimeInterface $dateexpiration = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:'id fournisseur is required')]
    private ?string $idfournisseur = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:'produit fournit is required')]
    private ?string $produitfournit = null;



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDatesignature(): ?\DateTimeInterface
    {
        return $this->datesignature;
    }

    public function setDatesignature(\DateTimeInterface $datesignature): self
    {
        $this->datesignature = $datesignature;

        return $this;
    }

    public function getDateexpiration(): ?\DateTimeInterface
    {
        return $this->dateexpiration;
    }

    public function setDateexpiration(\DateTimeInterface $dateexpiration): self
    {
        $this->dateexpiration = $dateexpiration;

        return $this;
    }

    public function getIdfournisseur(): ?string
    {
        return $this->idfournisseur;
    }

    public function setIdfournisseur(string $idfournisseur): self
    {
        $this->idfournisseur = $idfournisseur;

        return $this;
    }

    public function getProduitfournit(): ?string
    {
        return $this->produitfournit;
    }

    public function setProduitfournit(string $produitfournit): self
    {
        $this->produitfournit = $produitfournit;

        return $this;
    }

    public function __toString(){
        return $this->datesignature;
    }


}
