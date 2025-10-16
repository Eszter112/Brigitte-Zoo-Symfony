<?php

namespace App\Controller;

use App\Entity\Allees;
use App\Form\AlleesType;
use App\Repository\AlleesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/allees')]
final class AlleesController extends AbstractController
{
    #[Route(name: 'app_allees_index', methods: ['GET'])]
    public function index(AlleesRepository $alleesRepository): Response
    {
        return $this->render('allees/index.html.twig', [
            'allees' => $alleesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_allees_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $allee = new Allees();
        $form = $this->createForm(AlleesType::class, $allee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($allee);
            $entityManager->flush();

            return $this->redirectToRoute('app_allees_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('allees/new.html.twig', [
            'allee' => $allee,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_allees_show', methods: ['GET'])]
    public function show(Allees $allee): Response
    {
        return $this->render('allees/show.html.twig', [
            'allee' => $allee,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_allees_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Allees $allee, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AlleesType::class, $allee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_allees_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('allees/edit.html.twig', [
            'allee' => $allee,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_allees_delete', methods: ['POST'])]
    public function delete(Request $request, Allees $allee, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$allee->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($allee);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_allees_index', [], Response::HTTP_SEE_OTHER);
    }
}
