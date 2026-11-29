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
    // List comments so the admin can moderate them.
    public function index(CommentRepository $comments): Response
    {
        return $this->render('admin/comments/index.html.twig', [
            'comments' => $comments->createQueryBuilder('c')->leftJoin('c.article', 'a')->addSelect('a')->orderBy('c.date', 'DESC')->getQuery()->getResult(),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // Remove a comment after validating the CSRF token.
    // Remove the selected resource.
    public function delete(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('delete_comment_'.$comment->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        $em->remove($comment);
        $em->flush();
        $this->addFlash('success', 'Le commentaire a été supprimé.');
        return $this->redirectToRoute('app_admin_comment_index');
    }
}
