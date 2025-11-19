<?php

namespace App\Controller;

use App\Entity\Measurementt;
use App\Form\MeasurementtType;
use App\Repository\MeasurementtRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/measurementt')]
final class MeasurementtController extends AbstractController
{
    #[Route(name: 'app_measurementt_index', methods: ['GET'])]
    #[IsGranted('ROLE_MEASUREMENT_INDEX')]
    public function index(MeasurementtRepository $measurementtRepository): Response
    {
        return $this->render('measurementt/index.html.twig', [
            'measurementts' => $measurementtRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_measurementt_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_MEASUREMENT_NEW')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $measurementt = new Measurementt();

        // Grupy walidacyjne dla tworzenia: Default + new
        $form = $this->createForm(MeasurementtType::class, $measurementt, [
            'validation_groups' => ['Default', 'new'],
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($measurementt);
            $entityManager->flush();

            $this->addFlash('success', 'Measurement created.');
            return $this->redirectToRoute('app_measurementt_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('measurementt/new.html.twig', [
            'measurementt' => $measurementt,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_measurementt_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_MEASUREMENT_SHOW')]
    public function show(Measurementt $measurementt): Response
    {
        return $this->render('measurementt/show.html.twig', [
            'measurementt' => $measurementt,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_measurementt_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_MEASUREMENT_EDIT')]
    public function edit(Request $request, Measurementt $measurementt, EntityManagerInterface $entityManager): Response
    {
        // Grupy walidacyjne dla edycji: Default + edit
        $form = $this->createForm(MeasurementtType::class, $measurementt, [
            'validation_groups' => ['Default', 'edit'],
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Measurement updated.');
            return $this->redirectToRoute('app_measurementt_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('measurementt/edit.html.twig', [
            'measurementt' => $measurementt,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_measurementt_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_MEASUREMENT_DELETE')]
    public function delete(Request $request, Measurementt $measurementt, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$measurementt->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($measurementt);
            $entityManager->flush();
            $this->addFlash('success', 'Measurement deleted.');
        }

        return $this->redirectToRoute('app_measurementt_index', [], Response::HTTP_SEE_OTHER);
    }
}
