<?php

namespace App\Controller;

use App\Entity\Room;
use App\Entity\Staff;
use App\Entity\Reservation;
use App\Entity\Payment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function index(EntityManagerInterface $em)
    {
        return $this->render('admin/dashboard.html.twig', [
            'rooms' => $em->getRepository(Room::class)->count([]),
            'staff' => $em->getRepository(Staff::class)->count([]),
            'reservations' => $em->getRepository(Reservation::class)->count([]),
            'payments' => $em->getRepository(Payment::class)->count([]),
        ]);
    }
}
