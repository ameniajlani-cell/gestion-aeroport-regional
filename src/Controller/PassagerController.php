<?php

namespace App\Controller;

use App\Entity\Passager;
use App\Form\PassagerType;
use App\Repository\PassagerRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/passager')]
final class PassagerController extends AbstractController
{
    // Liste des passagers avec leur passeport
    #[Route(name: 'app_passager_index', methods: ['GET'])]
    public function index(PassagerRepository $passagerRepository): Response
    {
        return $this->render('passager/index.html.twig', [
            'passagers' => $passagerRepository->findAllAvecPasseport(),
        ]);
    }

    // Ajout : UN seul flush() enregistre le passager ET son passeport (cascade persist),
    // dans une seule transaction : on ne peut pas avoir un passager sans passeport.
    #[Route('/new', name: 'app_passager_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $passager = new Passager();
        $form = $this->createForm(PassagerType::class, $passager);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($passager);
            $entityManager->flush();

            $this->addFlash('success', 'Le passager et son passeport ont été enregistrés.');

            return $this->redirectToRoute('app_passager_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('passager/new.html.twig', [
            'passager' => $passager,
            'form' => $form,
        ]);
    }

    // Consultation
    #[Route('/{id}', name: 'app_passager_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Passager $passager): Response
    {
        return $this->render('passager/show.html.twig', [
            'passager' => $passager,
        ]);
    }

    // Modification : met à jour les deux tables
    #[Route('/{id}/edit', name: 'app_passager_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Passager $passager, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PassagerType::class, $passager);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le passager a été modifié.');

            return $this->redirectToRoute('app_passager_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('passager/edit.html.twig', [
            'passager' => $passager,
            'form' => $form,
        ]);
    }

    // Suppression : le passeport part avec le passager (cascade remove),
    // mais la base refuse si le passager a encore des réservations.
    #[Route('/{id}', name: 'app_passager_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Passager $passager, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $passager->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($passager);
                $entityManager->flush();
                $this->addFlash('success', 'Le passager et son passeport ont été supprimés.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Suppression impossible : ce passager a encore des réservations. Annulez-les d\'abord.');
            }
        } else {
            $this->addFlash('danger', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_passager_index', [], Response::HTTP_SEE_OTHER);
    }
}
