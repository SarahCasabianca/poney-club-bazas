<?php

namespace App\Repository;


// Database queries for horse data.
use App\Entity\Horse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Horse>
 */
class HorseRepository extends ServiceEntityRepository
{
    // Initialize the HorseRepository object and its default values.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Horse::class);
    }

    /**
     * @return Horse[]
    */
    // Load the horses together with their associated image.
    public function findAllWithImage(): array
    {
        return $this->createQueryBuilder('h')
            ->leftJoin('h.image', 'i')
            ->addSelect('i')
            ->orderBy('h.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Horse[] Returns an array of Horse objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('h.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Horse
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
