<?php

namespace App\Controller;

use App\Entity\CarnetVaccins;
use App\Form\CarnetVaccinsType;
use App\Repository\CarnetVaccinsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carnet/vaccins')]
final class CarnetVaccinsController extends AbstractController
{
    #[Route(name: 'app_carnet_vaccins_index', methods: ['GET'])]
    public function index(CarnetVaccinsRepository $carnetVaccinsRepository): Response
    {
        return $this->render('carnet_vaccins/index.html.twig', [
            'carnet_vaccins' => $carnetVaccinsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_carnet_vaccins_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $carnetVaccin = new CarnetVaccins();
        $form = $this->createForm(CarnetVaccinsType::class, $carnetVaccin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carnetVaccin);
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_vaccins_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet_vaccins/new.html.twig', [
            'carnet_vaccin' => $carnetVaccin,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_vaccins_show', methods: ['GET'])]
    public function show(CarnetVaccins $carnetVaccin): Response
    {
        return $this->render('carnet_vaccins/show.html.twig', [
            'carnet_vaccin' => $carnetVaccin,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_carnet_vaccins_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CarnetVaccins $carnetVaccin, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarnetVaccinsType::class, $carnetVaccin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_vaccins_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet_vaccins/edit.html.twig', [
            'carnet_vaccin' => $carnetVaccin,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_vaccins_delete', methods: ['POST'])]
    public function delete(Request $request, CarnetVaccins $carnetVaccin, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$carnetVaccin->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carnetVaccin);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_carnet_vaccins_index', [], Response::HTTP_SEE_OTHER);
    }
}
