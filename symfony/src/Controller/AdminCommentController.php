<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/commentaires', name: 'app_admin_comment_')]
class AdminCommentController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    // FEATURE:COMMENTS (7/10) - moderation list at /admin/commentaires (route app_admin_comment_index) -> admin/comments/index.html.twig
    // leftJoin + addSelect loads each comment's article in the same query (avoids one extra query per row, the N+1 problem).
    public function index(CommentRepository $comments): Response
    {
        return $this->render('admin/comments/index.html.twig', [
            'comments' => $comments->createQueryBuilder('c')->leftJoin('c.article', 'a')->addSelect('a')->orderBy('c.date', 'DESC')->getQuery()->getResult(),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // FEATURE:COMMENTS (9/10) - deletes one comment (POST only), flash message, redirect to app_admin_comment_index
    // Only reachable by a logged-in admin (access_control on ^/admin in security.yaml).
    public function delete(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        // The token is generated in admin/comments/index.html.twig; it proves the click came from our admin page (CSRF).
        if (!$this->isCsrfTokenValid('delete_comment_'.$comment->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        $em->remove($comment);
        $em->flush();
        $this->addFlash('success', 'Le commentaire a été supprimé.');
        return $this->redirectToRoute('app_admin_comment_index');
    }
}
