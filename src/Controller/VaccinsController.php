<?php

namespace App\Controller;

use App\Entity\Vaccins;
use App\Form\VaccinsType;
use App\Repository\VaccinsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vaccins')]
final class VaccinsController extends AbstractController
{
    #[Route(name: 'app_vaccins_index', methods: ['GET'])]
    public function index(VaccinsRepository $vaccinsRepository): Response
    {
        return $this->render('vaccins/index.html.twig', [
            'vaccins' => $vaccinsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_vaccins_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $vaccin = new Vaccins();
        $form = $this->createForm(VaccinsType::class, $vaccin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($vaccin);
            $entityManager->flush();

            return $this->redirectToRoute('app_vaccins_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('vaccins/new.html.twig', [
            'vaccin' => $vaccin,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_vaccins_show', methods: ['GET'])]
    public function show(Vaccins $vaccin): Response
    {
        return $this->render('vaccins/show.html.twig', [
            'vaccin' => $vaccin,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_vaccins_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Vaccins $vaccin, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VaccinsType::class, $vaccin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_vaccins_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('vaccins/edit.html.twig', [
            'vaccin' => $vaccin,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_vaccins_delete', methods: ['POST'])]
    public function delete(Request $request, Vaccins $vaccin, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$vaccin->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($vaccin);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_vaccins_index', [], Response::HTTP_SEE_OTHER);
    }
}
