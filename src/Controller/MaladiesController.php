<?php

namespace App\Controller;

use App\Entity\Maladies;
use App\Form\MaladiesType;
use App\Repository\MaladiesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/maladies')]
final class MaladiesController extends AbstractController
{
    #[Route(name: 'app_maladies_index', methods: ['GET'])]
    public function index(MaladiesRepository $maladiesRepository): Response
    {
        return $this->render('maladies/index.html.twig', [
            'maladies' => $maladiesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_maladies_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $malady = new Maladies();
        $form = $this->createForm(MaladiesType::class, $malady);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($malady);
            $entityManager->flush();

            return $this->redirectToRoute('app_maladies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('maladies/new.html.twig', [
            'malady' => $malady,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_maladies_show', methods: ['GET'])]
    public function show(Maladies $malady): Response
    {
        return $this->render('maladies/show.html.twig', [
            'malady' => $malady,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_maladies_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Maladies $malady, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MaladiesType::class, $malady);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_maladies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('maladies/edit.html.twig', [
            'malady' => $malady,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_maladies_delete', methods: ['POST'])]
    public function delete(Request $request, Maladies $malady, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$malady->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($malady);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_maladies_index', [], Response::HTTP_SEE_OTHER);
    }
}
