<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    public const STATUS_PENDING_CASH = 'pending_cash';
    public const STATUS_PAID = 'paid';
    public const STATUS_CANCELLED = 'cancelled';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateArrivee = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateDepart = null;

    #[ORM\Column(length: 50)]
    private string $statut = self::STATUS_PENDING_CASH;

    #[ORM\Column(type: 'integer')]
    private ?int $nombrePersonnes = null;

    #[ORM\Column(type: 'float')]
    private ?float $totalPrice = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Room $room = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?Payment $payment = null;

    #[ORM\ManyToMany(targetEntity: Service::class, inversedBy: 'reservations')]
    private Collection $services;

    public function __construct()
    {
        $this->services = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getDateArrivee(): ?\DateTimeInterface { return $this->dateArrivee; }
    public function setDateArrivee(\DateTimeInterface $d): self { $this->dateArrivee = $d; return $this; }
    public function getDateDepart(): ?\DateTimeInterface { return $this->dateDepart; }
    public function setDateDepart(\DateTimeInterface $d): self { $this->dateDepart = $d; return $this; }
    public function getStatut(): string { return $this->statut; }

    public function setStatut(string $statut): self
    {
        if (!in_array($statut, [
            self::STATUS_PENDING_CASH,
            self::STATUS_PAID,
            self::STATUS_CANCELLED
        ], true)) {
            throw new \InvalidArgumentException('Invalid status');
        }
        $this->statut = $statut;
        return $this;
    }

    public function getNombrePersonnes(): ?int { return $this->nombrePersonnes; }
    public function setNombrePersonnes(int $n): self { $this->nombrePersonnes = $n; return $this; }
    public function getTotalPrice(): ?float { return $this->totalPrice; }
    public function setTotalPrice(float $p): self { $this->totalPrice = $p; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(User $u): self { $this->user = $u; return $this; }
    public function getRoom(): ?Room { return $this->room; }
    public function setRoom(Room $r): self { $this->room = $r; return $this; }
    public function setPayment(?Payment $p): self { $this->payment = $p; return $this; }
}
