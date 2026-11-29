<?php

namespace App\Tests\Controller;

use App\Entity\Admin;
use App\Entity\Horse;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class AdminHorseControllerTest extends WebTestCase
{
    private function createAuthenticatedClient()
    {
        $client = static::createClient();
        $container = static::getContainer();

        $entityManager = $container->get(EntityManagerInterface::class);

        // Create or update a test administrator.
        $email = 'admin-test@poneyclub.test';
        $password = 'TestPassword123!';

        $admin = $entityManager->getRepository(Admin::class)
            ->findOneBy(['email' => $email]);

        if (!$admin) {
            $admin = (new Admin())
                ->setEmail($email)
                ->setPseudo('Administrateur test');
        }

        $hasher = $container->get(UserPasswordHasherInterface::class);
        $admin->setPassword($hasher->hashPassword($admin, $password));

        $entityManager->persist($admin);
        $entityManager->flush();

        // Log in through the admin login form.
        $crawler = $client->request('GET', '/admin/login');

        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => $email,
            '_password' => $password,
        ]);

        $client->submit($form);
        $client->followRedirect();

        return $client;
    }

    private function createTestHorse(EntityManagerInterface $entityManager): Horse
    {
        $horse = (new Horse())
            ->setName('TEST-Poney-' . uniqid())
            ->setBreed('Shetland')
            ->setCoat('Alezan')
            ->setGender('Hongre')
            ->setSize('1m25')
            ->setStatus('Actif');

        $entityManager->persist($horse);
        $entityManager->flush();

        return $horse;
    }

    public function testHorseListIsAccessible(): void
    {
        $client = $this->createAuthenticatedClient();

        $client->request('GET', '/admin/cavalerie');

        $this->assertResponseIsSuccessful();
    }

    public function testNewHorseFormIsAccessible(): void
    {
        $client = $this->createAuthenticatedClient();

        $crawler = $client->request('GET', '/admin/cavalerie/nouveau');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Ajouter un poney');
    }

    public function testNewHorseCanBeCreated(): void
    {
        $client = $this->createAuthenticatedClient();

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);

        $crawler = $client->request('GET', '/admin/cavalerie/nouveau');

        $form = $crawler->filter('form')->form();

        $horseName = 'TEST-Creation-' . uniqid();

        $form['horse[name]'] = $horseName;
        $form['horse[breed]'] = 'Shetland';
        $form['horse[coat]'] = 'Alezan';
        $form['horse[gender]'] = 'Hongre';
        $form['horse[size]'] = '1m25';
        $form['horse[status]'] = 'Actif';

        $client->submit($form);

        $this->assertResponseRedirects('/admin/cavalerie');

        $horse = $entityManager->getRepository(Horse::class)
            ->findOneBy(['name' => $horseName]);

        $this->assertNotNull($horse);

        // Clean up the test record.
        $entityManager->remove($horse);
        $entityManager->flush();
    }


    public function testHorseCanBeEdited(): void
    {
        $client = $this->createAuthenticatedClient();

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);

        $horse = $this->createTestHorse($entityManager);
        $horseId = $horse->getId();

        $crawler = $client->request(
            'GET',
            '/admin/cavalerie/' . $horseId . '/modifier'
        );

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();

        $form['horse[name]'] = 'TEST-Poney-Modifie-' . uniqid();
        $form['horse[breed]'] = 'Connemara';
        $form['horse[coat]'] = 'Gris';
        $form['horse[gender]'] = 'Hongre';
        $form['horse[size]'] = '1m40';
        $form['horse[status]'] = 'Retraité';

        $client->submit($form);

        $this->assertResponseRedirects('/admin/cavalerie');

        // Retrieve the entity again after the HTTP request.
        $entityManager->clear();

        $updatedHorse = $entityManager->getRepository(Horse::class)
            ->find($horseId);

        $this->assertNotNull($updatedHorse);
        $this->assertSame('Connemara', $updatedHorse->getBreed());
        $this->assertSame('Retraité', $updatedHorse->getStatus());

        // Clean up the test record.
        $entityManager->remove($updatedHorse);
        $entityManager->flush();
    }



    public function testHorseCanBeDeletedWithValidCsrfToken(): void
    {
        $client = $this->createAuthenticatedClient();
    
        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);
    
        // Create a test horse.
        $horse = $this->createTestHorse($entityManager);
        $horseId = $horse->getId();
    
        // Open the horse administration page.
        $crawler = $client->request('GET', '/admin/cavalerie');
    
        $this->assertResponseIsSuccessful();
    
        // Retrieve the deletion form for this specific horse.
        $form = $crawler->filter(
            sprintf('form[action="/admin/cavalerie/%d/supprimer"]', $horseId)
        )->form();
    
        // Submit the form with its valid CSRF token.
        $client->submit($form);
    
        $this->assertResponseRedirects('/admin/cavalerie');
    
        // Check that the horse has been deleted.
        $entityManager->clear();
    
        $deletedHorse = $entityManager->getRepository(Horse::class)
            ->find($horseId);
    
        $this->assertNull($deletedHorse);
    }


    public function testHorseCannotBeDeletedWithInvalidCsrfToken(): void
    {
        $client = $this->createAuthenticatedClient();

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);

        $horse = $this->createTestHorse($entityManager);
        $horseId = $horse->getId();

        $client->request(
            'POST',
            '/admin/cavalerie/' . $horseId . '/supprimer',
            ['_token' => 'invalid-token']
        );

        $this->assertResponseRedirects('/admin/cavalerie');

        $entityManager->clear();

        $existingHorse = $entityManager->getRepository(Horse::class)
            ->find($horseId);

        $this->assertNotNull($existingHorse);

        // Clean up the test record.
        $entityManager->remove($existingHorse);
        $entityManager->flush();
    }
}
