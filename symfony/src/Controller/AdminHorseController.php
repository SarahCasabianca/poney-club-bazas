<?php

namespace App\Controller;

use App\Entity\Horse;
use App\Entity\HorseImage;
use App\Form\HorseType;
use App\Repository\HorseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/cavalerie', name: 'app_admin_horse_')]
class AdminHorseController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    // List the horses managed from the admin area.
    public function index(HorseRepository $horseRepository): Response
    {
        return $this->render('admin/horses/index.html.twig', [
            'horses' => $horseRepository->findAllWithImage(),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    // Create a horse and handle its optional photo.
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger
    ): Response {
        $horse = new Horse();
        $form = $this->createForm(HorseType::class, $horse);
        $form->handleRequest($request);

        // Check this condition before continuing.
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($horse);
            $this->handleImage($form->get('imageFile')->getData(), $horse, $entityManager, $slugger);
            $entityManager->flush();

            $this->addFlash('success', 'Le poney a bien été ajouté.');

            return $this->redirectToRoute('app_admin_horse_index');
        }

        return $this->render('admin/horses/form.html.twig', [
            'form' => $form,
            'horse' => $horse,
            'page_title' => 'Ajouter un poney',
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    // Update the horse details and its photo.
    public function edit(
        Horse $horse,
        Request $request,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(HorseType::class, $horse);
        $form->handleRequest($request);

        // Check this condition before continuing.
        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImage($form->get('imageFile')->getData(), $horse, $entityManager, $slugger);
            $entityManager->flush();

            $this->addFlash('success', 'Les informations du poney ont bien été modifiées.');

            return $this->redirectToRoute('app_admin_horse_index');
        }

        return $this->render('admin/horses/form.html.twig', [
            'form' => $form,
            'horse' => $horse,
            'page_title' => 'Modifier ' . $horse->getName(),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', requirements: ['id' => '\\d+'], methods: ['POST'])]
    // Delete the selected horse and its stored image when needed.
    // Remove the selected resource.
    public function delete(
        Horse $horse,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Check this condition before continuing.
        if ($this->isCsrfTokenValid('delete_horse_' . $horse->getId(), $request->request->get('_token'))) {
            $imagePath = $horse->getImage()?->getPath();
            $entityManager->remove($horse);
            $entityManager->flush();
            $this->deleteUploadedImage($imagePath);
            $this->addFlash('success', 'Le poney a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_horse_index');
    }

    // Validate and store an uploaded horse image.

    private function handleImage(
        ?UploadedFile $file,
        Horse $horse,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger
    ): void {
        // Check this condition before continuing.
        if (!$file) {
            return;
        }

        $image = $horse->getImage();
        $oldPath = $image?->getPath();
        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/images/horses/uploads';

        // Check this condition before continuing.
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = strtolower((string) $slugger->slug($originalName));
        $fileName = $safeName . '-' . bin2hex(random_bytes(6)) . '.' . $file->guessExtension();
        $file->move($uploadDirectory, $fileName);
        $newPath = 'images/horses/uploads/' . $fileName;

        // Check this condition before continuing.
        if (!$image) {
            $image = (new HorseImage())->setHorse($horse);
            $entityManager->persist($image);
        }

        $image->setPath($newPath);
        $this->deleteUploadedImage($oldPath);
    }

    // Remove an uploaded file from the public uploads folder.

    private function deleteUploadedImage(?string $path): void
    {
        // Check this condition before continuing.
        if (!$path || !str_starts_with($path, 'images/horses/uploads/')) {
            return;
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/public/' . $path;
        // Check this condition before continuing.
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}
