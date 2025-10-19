<?php

namespace App\Controller;

use App\Entity\CarnetMaladies;
use App\Form\CarnetMaladiesType;
use App\Repository\CarnetMaladiesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carnet/maladies')]
final class CarnetMaladiesController extends AbstractController
{
    #[Route(name: 'app_carnet_maladies_index', methods: ['GET'])]
    public function index(CarnetMaladiesRepository $carnetMaladiesRepository): Response
    {
        return $this->render('carnet_maladies/index.html.twig', [
            'carnet_maladies' => $carnetMaladiesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_carnet_maladies_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $carnetMalady = new CarnetMaladies();
        $form = $this->createForm(CarnetMaladiesType::class, $carnetMalady);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carnetMalady);
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_maladies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet_maladies/new.html.twig', [
            'carnet_malady' => $carnetMalady,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_maladies_show', methods: ['GET'])]
    public function show(CarnetMaladies $carnetMalady): Response
    {
        return $this->render('carnet_maladies/show.html.twig', [
            'carnet_malady' => $carnetMalady,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_carnet_maladies_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CarnetMaladies $carnetMalady, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarnetMaladiesType::class, $carnetMalady);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_maladies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet_maladies/edit.html.twig', [
            'carnet_malady' => $carnetMalady,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_maladies_delete', methods: ['POST'])]
    public function delete(Request $request, CarnetMaladies $carnetMalady, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$carnetMalady->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carnetMalady);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_carnet_maladies_index', [], Response::HTTP_SEE_OTHER);
    }
}
