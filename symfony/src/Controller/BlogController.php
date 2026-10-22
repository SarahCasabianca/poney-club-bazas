<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Comment;
use App\Form\CommentType;
use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use App\Repository\LikeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog')]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('blog/index.html.twig', [
            'articles' => $articleRepository->findAllForBlog(),
        ]);
    }

    #[Route('/blog/{id}', name: 'app_article', requirements: ['id' => '\d+'])]
    public function show(
        Article $article,
        Request $request,
        EntityManagerInterface $entityManager,
        CommentRepository $commentRepository,
        LikeRepository $likeRepository,
    ): Response {
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Fixed by the server, never by the visitor
            $comment
                ->setArticle($article)
                ->setDate(new \DateTime());

            $entityManager->persist($comment);
            $entityManager->flush();

            $this->addFlash('success', 'Merci ! Votre commentaire a été publié.');

            return $this->redirectToRoute('app_article', ['id' => $article->getId()]);
        }

        return $this->render('blog/show.html.twig', [
            'article' => $article,
            'comments' => $commentRepository->findBy(['article' => $article], ['date' => 'ASC']),
            'likes' => $likeRepository->count(['article' => $article]),
            'form' => $form,
        ]);
    }
}