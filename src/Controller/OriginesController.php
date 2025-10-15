<?php

namespace App\Controller;

use App\Entity\Origines;
use App\Form\OriginesType;
use App\Repository\OriginesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/origines')]
final class OriginesController extends AbstractController
{
    #[Route(name: 'app_origines_index', methods: ['GET'])]
    public function index(OriginesRepository $originesRepository): Response
    {
        return $this->render('origines/index.html.twig', [
            'origines' => $originesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_origines_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $origine = new Origines();
        $form = $this->createForm(OriginesType::class, $origine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($origine);
            $entityManager->flush();

            return $this->redirectToRoute('app_origines_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('origines/new.html.twig', [
            'origine' => $origine,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_origines_show', methods: ['GET'])]
    public function show(Origines $origine): Response
    {
        return $this->render('origines/show.html.twig', [
            'origine' => $origine,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_origines_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Origines $origine, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OriginesType::class, $origine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_origines_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('origines/edit.html.twig', [
            'origine' => $origine,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_origines_delete', methods: ['POST'])]
    public function delete(Request $request, Origines $origine, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$origine->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($origine);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_origines_index', [], Response::HTTP_SEE_OTHER);
    }
}
