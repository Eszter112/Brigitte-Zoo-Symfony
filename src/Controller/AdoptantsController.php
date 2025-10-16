<?php

namespace App\Controller;

use App\Entity\Adoptants;
use App\Form\AdoptantsType;
use App\Repository\AdoptantsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/adoptants')]
final class AdoptantsController extends AbstractController
{
    #[Route(name: 'app_adoptants_index', methods: ['GET'])]
    public function index(AdoptantsRepository $adoptantsRepository): Response
    {
        return $this->render('adoptants/index.html.twig', [
            'adoptants' => $adoptantsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_adoptants_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $adoptant = new Adoptants();
        $form = $this->createForm(AdoptantsType::class, $adoptant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($adoptant);
            $entityManager->flush();

            return $this->redirectToRoute('app_adoptants_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('adoptants/new.html.twig', [
            'adoptant' => $adoptant,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_adoptants_show', methods: ['GET'])]
    public function show(Adoptants $adoptant): Response
    {
        return $this->render('adoptants/show.html.twig', [
            'adoptant' => $adoptant,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_adoptants_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Adoptants $adoptant, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AdoptantsType::class, $adoptant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_adoptants_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('adoptants/edit.html.twig', [
            'adoptant' => $adoptant,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_adoptants_delete', methods: ['POST'])]
    public function delete(Request $request, Adoptants $adoptant, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$adoptant->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($adoptant);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_adoptants_index', [], Response::HTTP_SEE_OTHER);
    }
}
