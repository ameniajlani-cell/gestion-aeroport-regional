<?php

namespace App\Controller;

use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationController extends AbstractController
{
    // Annulation d'une réservation (POST + CSRF), puis retour à la fiche du vol
    #[Route('/reservation/{id}', name: 'app_reservation_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        $volId = $reservation->getVol()->getId();

        if ($this->isCsrfTokenValid('delete' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $siege = $reservation->getSiege();
            $entityManager->remove($reservation);
            $entityManager->flush();
            $this->addFlash('success', sprintf('La réservation du siège %d a été annulée.', $siege));
        } else {
            $this->addFlash('danger', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_vol_show', ['id' => $volId], Response::HTTP_SEE_OTHER);
    }
}
