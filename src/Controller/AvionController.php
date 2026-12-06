<?php

namespace App\Controller;

use App\Entity\Avion;
use App\Form\AvionType;
use App\Repository\AvionRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/avion')]
final class AvionController extends AbstractController
{
    // Liste de la flotte
    #[Route(name: 'app_avion_index', methods: ['GET'])]
    public function index(AvionRepository $avionRepository): Response
    {
        return $this->render('avion/index.html.twig', [
            'avions' => $avionRepository->findAllAvecCompagnie(),
        ]);
    }

    // Ajout
    #[Route('/new', name: 'app_avion_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $avion = new Avion();
        $form = $this->createForm(AvionType::class, $avion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($avion);
            $entityManager->flush();

            $this->addFlash('success', 'L\'avion a été ajouté à la flotte.');

            return $this->redirectToRoute('app_avion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('avion/new.html.twig', [
            'avion' => $avion,
            'form' => $form,
        ]);
    }

    // Consultation
    #[Route('/{id}', name: 'app_avion_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Avion $avion): Response
    {
        return $this->render('avion/show.html.twig', [
            'avion' => $avion,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_avion_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Avion $avion, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AvionType::class, $avion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'L\'avion a été modifié.');

            return $this->redirectToRoute('app_avion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('avion/edit.html.twig', [
            'avion' => $avion,
            'form' => $form,
        ]);
    }

    // Suppression (POST uniquement + jeton CSRF)
    #[Route('/{id}', name: 'app_avion_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Avion $avion, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $avion->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($avion);
                $entityManager->flush();
                $this->addFlash('success', 'L\'avion a été supprimé.');
            } catch (ForeignKeyConstraintViolationException) {
                // La base refuse : au moins un vol utilise cet avion
                $this->addFlash('danger', 'Suppression impossible : cet avion est affecté à au moins un vol.');
            }
        } else {
            $this->addFlash('danger', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_avion_index', [], Response::HTTP_SEE_OTHER);
    }
}
