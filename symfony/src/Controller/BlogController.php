<?php

namespace App\Controller;


// Main controller for blog pages and actions.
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
use App\Entity\Like;
use Symfony\Component\HttpFoundation\JsonResponse;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog')]
    // Display the public list of blog articles.
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('blog/index.html.twig', [
            'articles' => $articleRepository->findAllForBlog(),
        ]);
    }

    #[Route('/blog/{id}', name: 'app_article', requirements: ['id' => '\d+'])]
    // Display one article and its comments.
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

        // Check this condition before continuing.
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


    #[Route('/blog/{id}/like', name: 'app_article_like', methods: ['POST'], requirements: ['id' => '\d+'])]
    // Register a like without requiring a page reload.
    public function like(
        Article $article,
        Request $request,
        LikeRepository $likeRepository,
        EntityManagerInterface $entityManager): JsonResponse {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid(
            'like_article_' . $article->getId(),
            $request->request->get('_token')
        )) {
            return $this->json([
                'success' => false,
                'message' => 'Jeton CSRF invalide.',
            ], 403);
        }

        $sessionId = $request->getSession()->getId();

        $existingLike = $likeRepository->findOneByArticleAndSession(
            $article,
            $sessionId
        );

        // Check this condition before continuing.
        if ($existingLike !== null) {
            return $this->json([
                'success' => true,
                'message' => 'Vous aimez déjà cet article.',
                'likes' => $likeRepository->count(['article' => $article]),
                'alreadyLiked' => true,
            ]);
        }

        $like = new Like();
        $like->setArticle($article);
        $like->setSessionId($sessionId);
        $like->setDate(new \DateTime());

        $entityManager->persist($like);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Like ajouté !',
            'likes' => $likeRepository->count(['article' => $article]),
            'alreadyLiked' => false,
        ]);

    }

}
