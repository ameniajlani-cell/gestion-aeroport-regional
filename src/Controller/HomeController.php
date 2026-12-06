<?php

namespace App\Controller;

use App\Enum\StatutAvion;
use App\Repository\AvionRepository;
use App\Repository\CompagnieRepository;
use App\Repository\PassagerRepository;
use App\Repository\VolRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // Tableau de bord : compteurs + prochains départs
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        CompagnieRepository $compagnieRepository,
        AvionRepository $avionRepository,
        VolRepository $volRepository,
        PassagerRepository $passagerRepository,
    ): Response {
        return $this->render('home/index.html.twig', [
            'nb_compagnies' => $compagnieRepository->count([]),
            'nb_avions' => $avionRepository->count([]),
            'nb_avions_actifs' => $avionRepository->count(['statut' => StatutAvion::Actif->value]),
            'nb_vols_a_venir' => $volRepository->compterAVenir(),
            'nb_passagers' => $passagerRepository->count([]),
            'prochains_vols' => $volRepository->prochains(5),
        ]);
    }
}
