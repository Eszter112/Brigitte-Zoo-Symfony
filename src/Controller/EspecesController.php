<?php

namespace App\Controller;

use App\Entity\Especes;
use App\Form\EspecesType;
use App\Repository\EspecesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/especes')]
final class EspecesController extends AbstractController
{
    #[Route(name: 'app_especes_index', methods: ['GET'])]
    public function index(EspecesRepository $especesRepository): Response
    {
        return $this->render('especes/index.html.twig', [
            'especes' => $especesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_especes_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $espece = new Especes();
        $form = $this->createForm(EspecesType::class, $espece);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($espece);
            $entityManager->flush();

            return $this->redirectToRoute('app_especes_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('especes/new.html.twig', [
            'espece' => $espece,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_especes_show', methods: ['GET'])]
    public function show(Especes $espece): Response
    {
        return $this->render('especes/show.html.twig', [
            'espece' => $espece,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_especes_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Especes $espece, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EspecesType::class, $espece);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_especes_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('especes/edit.html.twig', [
            'espece' => $espece,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_especes_delete', methods: ['POST'])]
    public function delete(Request $request, Especes $espece, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$espece->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($espece);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_especes_index', [], Response::HTTP_SEE_OTHER);
    }
}
