<?php

namespace App\Controller;

use App\Entity\Location;
use App\Form\LocationType;
use App\Repository\LocationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/location')]
final class LocationController extends AbstractController
{
    #[Route(name: 'app_location_index', methods: ['GET'])]
    #[IsGranted('ROLE_LOCATION_INDEX')]
    public function index(LocationRepository $locationRepository): Response
    {
        return $this->render('location/index.html.twig', [
            'locations' => $locationRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_location_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_LOCATION_NEW')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $location = new Location();

        // LAB D: osobna grupa walidacyjna dla tworzenia
        $form = $this->createForm(LocationType::class, $location, [
            'validation_groups' => ['new'],
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em->persist($location);
                $em->flush();
                $this->addFlash('success', 'Location created.');
                return $this->redirectToRoute('app_location_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->addFlash('danger', 'Error while creating location.');
            }
        }

        return $this->render('location/new.html.twig', [
            'location' => $location,
            'form'     => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_location_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_LOCATION_SHOW')]
    public function show(Location $location): Response
    {
        return $this->render('location/show.html.twig', [
            'location' => $location,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_location_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_LOCATION_EDIT')]
    public function edit(Request $request, Location $location, EntityManagerInterface $em): Response
    {
        // LAB D: osobna grupa walidacyjna dla edycji
        $form = $this->createForm(LocationType::class, $location, [
            'validation_groups' => ['edit'],
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em->flush();
                $this->addFlash('success', 'Location updated.');
                return $this->redirectToRoute('app_location_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->addFlash('danger', 'Error while updating location.');
            }
        }

        return $this->render('location/edit.html.twig', [
            'location' => $location,
            'form'     => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_location_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_LOCATION_DELETE')]
    public function delete(Request $request, Location $location, EntityManagerInterface $em): Response
    {
        // Dla zwykłych formularzy używamy $request->request, nie getPayload()
        $token = $request->request->getString('_token');

        if ($this->isCsrfTokenValid('delete'.$location->getId(), $token)) {
            try {
                $em->remove($location);
                $em->flush();
                $this->addFlash('success', 'Location deleted.');
            } catch (\Throwable $e) {
                $this->addFlash('danger', 'Error while deleting location.');
            }
        } else {
            $this->addFlash('warning', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('app_location_index', [], Response::HTTP_SEE_OTHER);
    }
}
