<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use App\Repository\HorseRepository;
use App\Repository\RateRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AdminController extends AbstractController
{
    #[Route('/admin/login', name: 'app_admin_login')]
    // Handle the admin login form and authenticate the account.
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Check this condition before continuing.
        if ($this->getUser()) {
            return $this->redirectToRoute('app_admin_dashboard');
        }

        return $this->render('admin/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route('/admin', name: 'app_admin_dashboard')]
    // Show the main admin dashboard and its content counts.
    public function dashboard(
        HorseRepository $horseRepository,
        RateRepository $rateRepository,
        ArticleRepository $articleRepository,
        CommentRepository $commentRepository
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'counts' => [
                'horses' => $horseRepository->count([]),
                'rates' => $rateRepository->count([]),
                'articles' => $articleRepository->count([]),
                'comments' => $commentRepository->count([]),
            ],
        ]);
    }

    #[Route('/admin/logout', name: 'app_admin_logout', methods: ['GET'])]
    // The firewall handles the logout route.
    public function logout(): void
    {
        throw new \LogicException('This method is intercepted by the logout firewall.');
    }
}
