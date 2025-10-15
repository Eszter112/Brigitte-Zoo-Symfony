<?php

namespace App\Controller;

use App\Entity\Ordres;
use App\Form\OrdresType;
use App\Repository\OrdresRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/ordres')]
final class OrdresController extends AbstractController
{
    #[Route(name: 'app_ordres_index', methods: ['GET'])]
    public function index(OrdresRepository $ordresRepository): Response
    {
        return $this->render('ordres/index.html.twig', [
            'ordres' => $ordresRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_ordres_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ordre = new Ordres();
        $form = $this->createForm(OrdresType::class, $ordre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($ordre);
            $entityManager->flush();

            return $this->redirectToRoute('app_ordres_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('ordres/new.html.twig', [
            'ordre' => $ordre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_ordres_show', methods: ['GET'])]
    public function show(Ordres $ordre): Response
    {
        return $this->render('ordres/show.html.twig', [
            'ordre' => $ordre,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_ordres_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ordres $ordre, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OrdresType::class, $ordre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_ordres_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('ordres/edit.html.twig', [
            'ordre' => $ordre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_ordres_delete', methods: ['POST'])]
    public function delete(Request $request, Ordres $ordre, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$ordre->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($ordre);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_ordres_index', [], Response::HTTP_SEE_OTHER);
    }
}
