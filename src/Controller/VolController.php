<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\Vol;
use App\Form\ReservationType;
use App\Form\VolType;
use App\Repository\ReservationRepository;
use App\Repository\VolRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vol')]
final class VolController extends AbstractController
{
    // Liste des vols + recherche (?destination=...&date=AAAA-MM-JJ, les deux sont facultatifs)
    #[Route(name: 'app_vol_index', methods: ['GET'])]
    public function index(Request $request, VolRepository $volRepository): Response
    {
        $destination = trim($request->query->getString('destination'));
        $dateTexte = trim($request->query->getString('date'));

        // Une date non valide est simplement ignorée
        $date = null;
        if ($dateTexte !== '') {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $dateTexte) ?: null;
        }

        return $this->render('vol/index.html.twig', [
            'vols' => $volRepository->rechercher($destination, $date),
            'filtre_destination' => $destination,
            'filtre_date' => $date?->format('Y-m-d') ?? '',
            'filtre_actif' => $destination !== '' || $date !== null,
        ]);
    }

    // Planification d'un vol
    #[Route('/new', name: 'app_vol_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $vol = new Vol();
        $form = $this->createForm(VolType::class, $vol);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($vol);
            $entityManager->flush();

            $this->addFlash('success', 'Le vol a été planifié.');

            return $this->redirectToRoute('app_vol_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('vol/new.html.twig', [
            'vol' => $vol,
            'form' => $form,
        ]);
    }

    // Fiche détaillée du vol : infos, capacité, passagers, et formulaire de réservation
    #[Route('/{id}', name: 'app_vol_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(
        Request $request,
        Vol $vol,
        ReservationRepository $reservationRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $reservations = $reservationRepository->findParVol($vol);
        $capacite = (int) $vol->getAvion()->getCapacite();
        $occupes = count($reservations);
        $restantes = max(0, $capacite - $occupes);
        $parti = $vol->getDateDepart() <= new \DateTimeImmutable();   // R9
        $complet = $restantes === 0;                                   // R6

        $form = null;

        if (!$parti && !$complet) {
            $reservation = (new Reservation())->setVol($vol);
            $form = $this->createForm(ReservationType::class, $reservation);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $entityManager->persist($reservation);
                $entityManager->flush();

                $this->addFlash('success', sprintf('Siège %d réservé pour %s.', $reservation->getSiege(), $reservation->getPassager()));

                return $this->redirectToRoute('app_vol_show', ['id' => $vol->getId()], Response::HTTP_SEE_OTHER);
            }
        } elseif ($request->isMethod('POST')) {
            // Même si quelqu'un contourne la page, le serveur refuse (R9 puis R6)
            $this->addFlash('danger', $parti
                ? 'Ce vol a déjà décollé : les réservations sont closes.'
                : 'Ce vol est complet : plus aucune place disponible.');

            return $this->redirectToRoute('app_vol_show', ['id' => $vol->getId()], Response::HTTP_SEE_OTHER);
        }

        // Sièges libres, présentés en plages : "2-4, 6-8, 10-180"
        $numerosPris = array_map(fn (Reservation $r) => $r->getSiege(), $reservations);
        $libres = $capacite > 0 ? array_values(array_diff(range(1, $capacite), $numerosPris)) : [];

        return $this->render('vol/show.html.twig', [
            'vol' => $vol,
            'reservations' => $reservations,
            'capacite' => $capacite,
            'occupes' => $occupes,
            'restantes' => $restantes,
            'pourcentage' => $capacite > 0 ? (int) round($occupes / $capacite * 100) : 0,
            'parti' => $parti,
            'complet' => $complet,
            'sieges_libres' => $this->formaterPlages($libres),
            'form' => $form,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_vol_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Vol $vol, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VolType::class, $vol);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le vol a été modifié.');

            return $this->redirectToRoute('app_vol_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('vol/edit.html.twig', [
            'vol' => $vol,
            'form' => $form,
        ]);
    }

    // Suppression : les réservations du vol sont supprimées avec lui (ON DELETE CASCADE)
    #[Route('/{id}', name: 'app_vol_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Vol $vol, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $vol->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($vol);
            $entityManager->flush();
            $this->addFlash('success', 'Le vol et ses réservations ont été supprimés.');
        } else {
            $this->addFlash('danger', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_vol_index', [], Response::HTTP_SEE_OTHER);
    }

    /** [1,2,3,5,6,9] devient "1-3, 5-6, 9" */
    private function formaterPlages(array $nombres): string
    {
        $plages = [];
        $debut = $precedent = null;

        foreach ($nombres as $n) {
            if ($debut === null) {
                $debut = $precedent = $n;
            } elseif ($n === $precedent + 1) {
                $precedent = $n;
            } else {
                $plages[] = $debut === $precedent ? (string) $debut : $debut . '-' . $precedent;
                $debut = $precedent = $n;
            }
        }

        if ($debut !== null) {
            $plages[] = $debut === $precedent ? (string) $debut : $debut . '-' . $precedent;
        }

        return implode(', ', $plages);
    }
}
