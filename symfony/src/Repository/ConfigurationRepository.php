<?php

namespace App\Repository;


// Database queries for configuration data.
use App\Entity\Configuration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Configuration>
 */
class ConfigurationRepository extends ServiceEntityRepository
{
    // Initialize the ConfigurationRepository object and its default values.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Configuration::class);
    }

    // Return one configuration value by its key.

    public function getValue(string $name, ?string $default = null): ?string
    {
        $configuration = $this->findOneBy(['name' => $name]);
    
        return $configuration?->getValue() ?? $default;
    }


    // Build an array of the saved settings for Twig.


    public function getAllAsArray(): array
    {
        $values = [];

        // Process each item in the collection.
        foreach ($this->findAll() as $configuration) {
            $values[$configuration->getName()] = $configuration->getValue();
        }

        return $values;
    }

    // Create or update a setting in the database.

    public function setValue(string $name, string $value): void
    {
        $configuration = $this->findOneBy(['name' => $name]);

        // Check this condition before continuing.
        if (!$configuration) {
            $configuration = new Configuration();
            $configuration->setName($name);
            $this->getEntityManager()->persist($configuration);
        }

        $configuration->setValue($value);
        $this->getEntityManager()->flush();
    }

//    /**
//     * @return Configuration[] Returns an array of Configuration objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Configuration
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
