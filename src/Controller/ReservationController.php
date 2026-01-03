<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\Room;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReservationController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/reservation/new/{roomId}', name: 'app_reservation_new', methods: ['GET', 'POST'])]
    public function new(
        int $roomId,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $room = $em->getRepository(Room::class)->find($roomId);

        if (!$room) {
            throw $this->createNotFoundException('Room not found');
        }

        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $days = $reservation->getDateDepart()
                ->diff($reservation->getDateArrivee())
                ->days;

            if ($days <= 0) {
                $this->addFlash('error', 'Invalid dates selected.');
                return $this->redirectToRoute('app_reservation_new', [
                    'roomId' => $roomId
                ]);
            }

            $reservation
                ->setRoom($room)
                ->setUser($this->getUser())
                ->setTotalPrice($days * $room->getPrice())
                ->setStatut(Reservation::STATUS_PENDING_CASH);

            $em->persist($reservation);
            $em->flush();

            return $this->redirectToRoute('app_payment_new', [
                'reservationId' => $reservation->getId()
            ]);
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form->createView(),
            'room' => $room,
        ]);
    }
}
