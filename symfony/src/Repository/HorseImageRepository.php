<?php

namespace App\Repository;


// Database queries for horseimage data.
use App\Entity\HorseImage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<HorseImage>
 */
class HorseImageRepository extends ServiceEntityRepository
{
    // Initialize the HorseImageRepository object and its default values.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HorseImage::class);
    }

//    /**
//     * @return HorseImage[] Returns an array of HorseImage objects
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

//    public function findOneBySomeField($value): ?HorseImage
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
