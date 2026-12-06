<?php

namespace App\Controller;

use App\Entity\Compagnie;
use App\Form\CompagnieType;
use App\Repository\CompagnieRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/compagnie')]
final class CompagnieController extends AbstractController
{
    // Liste de toutes les compagnies
    #[Route(name: 'app_compagnie_index', methods: ['GET'])]
    public function index(CompagnieRepository $compagnieRepository): Response
    {
        return $this->render('compagnie/index.html.twig', [
            'compagnies' => $compagnieRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    // Ajout
    #[Route('/new', name: 'app_compagnie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $compagnie = new Compagnie();
        $form = $this->createForm(CompagnieType::class, $compagnie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($compagnie);
            $entityManager->flush();

            $this->addFlash('success', 'La compagnie a été ajoutée.');

            return $this->redirectToRoute('app_compagnie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('compagnie/new.html.twig', [
            'compagnie' => $compagnie,
            'form' => $form,
        ]);
    }

    // Consultation
    #[Route('/{id}', name: 'app_compagnie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Compagnie $compagnie): Response
    {
        return $this->render('compagnie/show.html.twig', [
            'compagnie' => $compagnie,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_compagnie_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Compagnie $compagnie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CompagnieType::class, $compagnie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'La compagnie a été modifiée.');

            return $this->redirectToRoute('app_compagnie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('compagnie/edit.html.twig', [
            'compagnie' => $compagnie,
            'form' => $form,
        ]);
    }

    // Suppression (POST uniquement + jeton CSRF)
    #[Route('/{id}', name: 'app_compagnie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Compagnie $compagnie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $compagnie->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($compagnie);
                $entityManager->flush();
                $this->addFlash('success', 'La compagnie a été supprimée.');
            } catch (ForeignKeyConstraintViolationException) {
                // La base refuse : des avions ou des vols utilisent encore cette compagnie
                $this->addFlash('danger', 'Suppression impossible : cette compagnie possède encore des avions ou des vols.');
            }
        } else {
            $this->addFlash('danger', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_compagnie_index', [], Response::HTTP_SEE_OTHER);
    }
}
