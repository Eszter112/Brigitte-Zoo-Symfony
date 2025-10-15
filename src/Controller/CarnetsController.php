<?php

namespace App\Controller;

use App\Entity\Carnets;
use App\Form\CarnetsType;
use App\Repository\CarnetsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carnets')]
final class CarnetsController extends AbstractController
{
    #[Route(name: 'app_carnets_index', methods: ['GET'])]
    public function index(CarnetsRepository $carnetsRepository): Response
    {
        return $this->render('carnets/index.html.twig', [
            'carnets' => $carnetsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_carnets_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $carnet = new Carnets();
        $form = $this->createForm(CarnetsType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carnet);
            $entityManager->flush();

            return $this->redirectToRoute('app_carnets_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnets/new.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnets_show', methods: ['GET'])]
    public function show(Carnets $carnet): Response
    {
        return $this->render('carnets/show.html.twig', [
            'carnet' => $carnet,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_carnets_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Carnets $carnet, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarnetsType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_carnets_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnets/edit.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnets_delete', methods: ['POST'])]
    public function delete(Request $request, Carnets $carnet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$carnet->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carnet);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_carnets_index', [], Response::HTTP_SEE_OTHER);
    }
}
