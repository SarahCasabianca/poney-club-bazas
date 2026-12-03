<?php

namespace App\Controller;


// Public blog: article list (/blog), article page with comments (/blog/{id}) and the AJAX like action.
// Articles themselves are created and edited in AdminBlogController.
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
    // FEATURE:BLOG_ADMIN (7/8) - public list at /blog (route app_blog) -> ArticleRepository::findAllForBlog -> blog/index.html.twig
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('blog/index.html.twig', [
            'articles' => $articleRepository->findAllForBlog(),
        ]);
    }

    #[Route('/blog/{id}', name: 'app_article', requirements: ['id' => '\d+'])]
    // Article page /blog/{id} (route app_article). Symfony loads the Article from {id} automatically (404 if missing).
    // FEATURE:COMMENTS (2/10) - builds CommentType and saves the comment on POST -> Comment entity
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

        // Valid = CSRF token OK and the Assert rules of the Comment entity passed.
        if ($form->isSubmitted() && $form->isValid()) {
            // The article and the date are set by the server, never by the visitor (not form fields).
            $comment
                ->setArticle($article)
                ->setDate(new \DateTime());

            $entityManager->persist($comment);
            $entityManager->flush();

            $this->addFlash('success', 'Merci ! Votre commentaire a été publié.');

            // Redirect after POST so a page refresh does not send the comment twice.
            return $this->redirectToRoute('app_article', ['id' => $article->getId()]);
        }

        // FEATURE:COMMENTS (4/10) - loads the article comments (oldest first) -> blog/show.html.twig
        // FEATURE:LIKE_BUTTON (1/8) - counts existing likes for the first display -> blog/show.html.twig
        return $this->render('blog/show.html.twig', [
            'article' => $article,
            'comments' => $commentRepository->findBy(['article' => $article], ['date' => 'ASC']),
            'likes' => $likeRepository->count(['article' => $article]),
            'form' => $form,
        ]);
    }


    #[Route('/blog/{id}/like', name: 'app_article_like', methods: ['POST'], requirements: ['id' => '\d+'])]
    // FEATURE:LIKE_BUTTON (4/8) - called by fetch() in public/js/app.js, answers JSON -> LikeRepository::findOneByArticleAndSession
    // No account is needed: a like is tied to the PHP session id, so one like per browser session.
    public function like(
        Article $article,
        Request $request,
        LikeRepository $likeRepository,
        EntityManagerInterface $entityManager): JsonResponse {
        // The token comes from data-token in blog/show.html.twig; it blocks likes forged from another site (CSRF).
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

        // Already liked in this session: save nothing, just send back the current count.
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
