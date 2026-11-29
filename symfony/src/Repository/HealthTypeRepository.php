<?php

namespace App\Repository;


// Database queries for healthtype data.
use App\Entity\HealthType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<HealthType>
 */
class HealthTypeRepository extends ServiceEntityRepository
{
    // Initialize the HealthTypeRepository object and its default values.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HealthType::class);
    }

//    /**
//     * @return HealthType[] Returns an array of HealthType objects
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

//    public function findOneBySomeField($value): ?HealthType
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
