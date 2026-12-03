<?php

namespace App\Repository;


// Database queries for the Comment entity. No custom method: BlogController::show uses the built-in findBy(),
// and AdminCommentController::index builds its own query with createQueryBuilder().
use App\Entity\Comment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    // Tells Doctrine that this repository manages the Comment entity.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }
}
