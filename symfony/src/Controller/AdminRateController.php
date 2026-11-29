<?php

namespace App\Controller;

use App\Entity\Rate;
use App\Repository\ConfigurationRepository;
use App\Repository\RateCategoryRepository;
use App\Repository\RateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/tarifs', name: 'app_admin_rate_')]
class AdminRateController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET', 'POST'])]
    // Manage the season label and display all rate categories.
    public function index(
        Request $request,
        RateCategoryRepository $categoryRepository,
        ConfigurationRepository $configurationRepository
    ): Response {
        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('rate_season', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            $season = trim((string) $request->request->get('season', ''));

            // Check this condition before continuing.
            if (!preg_match('/^\\d{4}-\\d{4}$/', $season)) {
                $this->addFlash('error', 'La saison doit être au format AAAA-AAAA, par exemple 2025-2026.');
            } else {
                $years = explode('-', $season);

                // Check this condition before continuing.
                if ((int) $years[1] !== (int) $years[0] + 1) {
                    $this->addFlash('error', 'La deuxième année doit suivre la première année.');
                } else {
                    $configurationRepository->setValue('rates_season', $season);
                    $this->addFlash('success', 'La saison des tarifs a été mise à jour.');
                }
            }

            return $this->redirectToRoute('app_admin_rate_index');
        }

        return $this->render('admin/rates/index.html.twig', [
            'categories' => $categoryRepository->findAllWithRates(),
            'season' => $configurationRepository->getValue('rates_season'),
        ]);
    }

    #[Route('/categories', name: 'categories', methods: ['GET', 'POST'])]
    // Create and update the categories used to group rates.
    public function categories(Request $request, RateCategoryRepository $categories, EntityManagerInterface $entityManager): Response
    {
        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('rate_categories', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }
            $name = trim((string) $request->request->get('name', ''));
            $note = trim((string) $request->request->get('note', ''));
            $position = filter_var($request->request->get('position'), FILTER_VALIDATE_INT);
            // Check this condition before continuing.
            if ($name === '' || mb_strlen($name) > 150 || $position === false || $position < 1) {
                $this->addFlash('error', 'Vérifiez le nom et la position de la catégorie.');
            } else {
                $category = new \App\Entity\RateCategory();
                $category->setName($name)->setNote($note !== '' ? $note : null)->setPosition($position);
                $entityManager->persist($category);
                $entityManager->flush();
                $this->addFlash('success', 'La catégorie de tarifs a été ajoutée.');
            }
            return $this->redirectToRoute('app_admin_rate_categories');
        }
        return $this->render('admin/rates/categories.html.twig', ['categories' => $categories->findBy([], ['position' => 'ASC'])]);
    }

    #[Route('/categories/{id}/modifier', name: 'category_edit', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // Save the name, note and display order of a category.
    public function editCategory(\App\Entity\RateCategory $category, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('edit_rate_category_'.$category->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        $name = trim((string) $request->request->get('name', ''));
        $note = trim((string) $request->request->get('note', ''));
        $position = filter_var($request->request->get('position'), FILTER_VALIDATE_INT);
        // Check this condition before continuing.
        if ($name === '' || mb_strlen($name) > 150 || $position === false || $position < 1) {
            $this->addFlash('error', 'Vérifiez le nom et la position de la catégorie.');
        } else {
            $category->setName($name)->setNote($note !== '' ? $note : null)->setPosition($position);
            $entityManager->flush();
            $this->addFlash('success', 'La catégorie a été modifiée.');
        }
        return $this->redirectToRoute('app_admin_rate_categories');
    }

    #[Route('/categories/{id}/supprimer', name: 'category_delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // Delete a category after checking the request token.
    // Remove the selected resource.
    public function deleteCategory(\App\Entity\RateCategory $category, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('delete_rate_category_'.$category->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        // Check this condition before continuing.
        if ($category->getRates()->count() > 0) {
            $this->addFlash('error', 'Cette catégorie contient des tarifs. Déplacez-les avant de la supprimer.');
        } else {
            $entityManager->remove($category);
            $entityManager->flush();
            $this->addFlash('success', 'La catégorie a été supprimée.');
        }
        return $this->redirectToRoute('app_admin_rate_categories');
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    // Create a new rate and attach it to a category.
    public function new(
        Request $request,
        RateCategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $rate = new Rate();

        return $this->handleForm($request, $rate, $categoryRepository, $entityManager, 'new');
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'])]
    // Update the selected rate.
    public function edit(
        Rate $rate,
        Request $request,
        RateCategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    ): Response {
        return $this->handleForm($request, $rate, $categoryRepository, $entityManager, 'edit');
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    // Delete the selected rate after validating the request.
    // Remove the selected resource.
    public function delete(
        Rate $rate,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('delete_rate_' . $rate->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $entityManager->remove($rate);
        $entityManager->flush();

        $this->addFlash('success', 'Le tarif a été supprimé.');
        return $this->redirectToRoute('app_admin_rate_index');
    }

    // Validate the submitted values and save the rate.

    private function handleForm(
        Request $request,
        Rate $rate,
        RateCategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager,
        string $mode
    ): Response {
        $categories = $categoryRepository->findBy([], ['position' => 'ASC']);

        // Check this condition before continuing.
        if ($categories === []) {
            $this->addFlash('error', 'Créez d’abord une catégorie de tarifs dans la base de données.');
            return $this->redirectToRoute('app_admin_rate_index');
        }

        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('rate_form', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            $name = trim((string) $request->request->get('name', ''));
            $price = str_replace(',', '.', trim((string) $request->request->get('price', '')));
            $description = trim((string) $request->request->get('description', ''));
            $position = filter_var($request->request->get('position'), FILTER_VALIDATE_INT);
            $categoryId = filter_var($request->request->get('category'), FILTER_VALIDATE_INT);
            $category = $categoryId ? $categoryRepository->find($categoryId) : null;

            // Check this condition before continuing.
            if (
                $name === ''
                || mb_strlen($name) > 150
                || !is_numeric($price)
                || (float) $price < 0
                || !preg_match('/^\d{1,4}(\.\d{1,2})?$/', $price)
                || $position === false
                || $position < 1
                || !$category
            ) {
                $this->addFlash('error', 'Vérifiez le nom, le prix, la position et la catégorie du tarif.');
            } else {
                $rate->setName($name)
                    ->setPrice(number_format((float) $price, 2, '.', ''))
                    ->setDescription($description !== '' ? $description : null)
                    ->setPosition($position)
                    ->setCategory($category);

                $entityManager->persist($rate);
                $entityManager->flush();

                $this->addFlash('success', $mode === 'new' ? 'Le tarif a été ajouté.' : 'Le tarif a été modifié.');
                return $this->redirectToRoute('app_admin_rate_index');
            }
        }

        return $this->render('admin/rates/form.html.twig', [
            'rate' => $rate,
            'categories' => $categories,
            'mode' => $mode,
        ]);
    }
}
