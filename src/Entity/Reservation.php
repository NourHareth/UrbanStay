<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?\DateTimeInterface $date_arrivée = null;

    #[ORM\Column(length: 255)]
    private ?\DateTimeInterface $date_depart = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre_personnes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateArrivée(): ?\DateTimeInterface
    {
        return $this->date_arrivée;
    }

    public function setDateArrivée(\DateTimeInterface $date_arrivée): self
    {
        $this->date_arrivée = $date_arrivée;

        return $this;
    }

    public function getDateDepart(): ?\DateTimeInterface
    {
        return $this->date_depart;
    }

    public function setDateDepart(\DateTimeInterface $date_depart): self
    {
        $this->date_depart = $date_depart;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getNombrePersonnes(): ?string
    {
        return $this->nombre_personnes;
    }

    public function setNombrePersonnes(string $nombre_personnes): static
    {
        $this->nombre_personnes = $nombre_personnes;

        return $this;
    }
}
