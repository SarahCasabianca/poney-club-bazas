<?php

namespace App\Repository;


// Database queries for the Like entity (table `like`).
use App\Entity\Like;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Article;

/**
 * @extends ServiceEntityRepository<Like>
 */
class LikeRepository extends ServiceEntityRepository
{
    // Tells Doctrine that this repository manages the Like entity.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Like::class);
    }

    // FEATURE:LIKE_BUTTON (5/8) - checks if this session already liked the article -> back to BlogController::like
    // findOneBy() builds a parameterized query, so the session id cannot inject SQL.
    public function findOneByArticleAndSession(Article $article, string $sessionId): ?Like
    {
        return $this->findOneBy([
            'article' => $article,
            'sessionId' => $sessionId,
        ]);
    }
}
