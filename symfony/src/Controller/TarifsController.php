<?php

namespace App\Controller;


// Main controller for tarifs pages and actions.
use App\Repository\ConfigurationRepository;
use App\Repository\RateCategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TarifsController extends AbstractController
{
    #[Route('/tarifs', name: 'app_tarifs')]
    // Load the rate categories and the season label for the public page.
    public function index(
        RateCategoryRepository $rateCategoryRepository,
        ConfigurationRepository $configurationRepository,
    ): Response {
        return $this->render('tarifs/index.html.twig', [
            'categories' => $rateCategoryRepository->findAllWithRates(),
            'season' => $configurationRepository->getValue('rates_season'),
        ]);
    }
}
