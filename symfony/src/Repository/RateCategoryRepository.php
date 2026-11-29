<?php

namespace App\Repository;


// Database queries for rate category data.
use App\Entity\RateCategory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RateCategory>
 */
class RateCategoryRepository extends ServiceEntityRepository
{
    // Initialize the RateCategoryRepository object and its default values.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RateCategory::class);
    }

    /**
     * @return RateCategory[]
     */
    // Load categories and their rates in display order.
    public function findAllWithRates(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.rates', 'r')
            ->addSelect('r')
            ->orderBy('c.position', 'ASC')
            ->addOrderBy('r.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return RateCategory[] Returns an array of RateCategory objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?RateCategory
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
