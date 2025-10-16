<?php

namespace App\Controller;

use App\Entity\Cages;
use App\Form\CagesType;
use App\Repository\CagesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cages')]
final class CagesController extends AbstractController
{
    #[Route(name: 'app_cages_index', methods: ['GET'])]
    public function index(CagesRepository $cagesRepository): Response
    {
        return $this->render('cages/index.html.twig', [
            'cages' => $cagesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_cages_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $cage = new Cages();
        $form = $this->createForm(CagesType::class, $cage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($cage);
            $entityManager->flush();

            return $this->redirectToRoute('app_cages_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('cages/new.html.twig', [
            'cage' => $cage,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_cages_show', methods: ['GET'])]
    public function show(Cages $cage): Response
    {
        return $this->render('cages/show.html.twig', [
            'cage' => $cage,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_cages_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Cages $cage, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CagesType::class, $cage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_cages_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('cages/edit.html.twig', [
            'cage' => $cage,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_cages_delete', methods: ['POST'])]
    public function delete(Request $request, Cages $cage, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$cage->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($cage);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_cages_index', [], Response::HTTP_SEE_OTHER);
    }
}
