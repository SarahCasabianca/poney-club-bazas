<?php

namespace App\Tests\Controller;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminSecurityTest extends WebTestCase
{
    public function testAdminLoginPageIsAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/admin/login');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Administration');
    }

    public function testAnonymousUserCannotAccessDashboard(): void
    {
        $client = static::createClient();

        $client->request('GET', '/admin');

        $this->assertResponseRedirects('/admin/login');
    }

    public function testInvalidCredentialsAreRejected(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/admin/login');

        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'inconnu@example.test',
            '_password' => 'MauvaisMotDePasse123!',
        ]);

        $client->submit($form);

        $client->followRedirect();

        $this->assertResponseIsSuccessful();

        $this->assertSelectorTextContains(
            '.alert-danger',
            'Adresse e-mail ou mot de passe incorrect.'
        );
    }

    public function testAdminCanLogIn(): void
    {
        $client = static::createClient();

        $container = static::getContainer();

        $entityManager = $container->get(EntityManagerInterface::class);

        $email = 'admin-test@poneyclub.test';
        $plainPassword = 'TestPassword123!';

        // Création d'un administrateur réservé aux tests.
        $repository = $entityManager->getRepository(Admin::class);
        $existingAdmin = $repository->findOneBy(['email' => $email]);

        if ($existingAdmin !== null) {
            $entityManager->remove($existingAdmin);
            $entityManager->flush();
        }

        $admin = (new Admin())
            ->setEmail($email)
            ->setPseudo('Administrateur test');

        $hasher = $container->get(UserPasswordHasherInterface::class);

        $admin->setPassword(
            $hasher->hashPassword($admin, $plainPassword)
        );

        $entityManager->persist($admin);
        $entityManager->flush();

        // Récupération du formulaire et de son jeton CSRF.
        $crawler = $client->request('GET', '/admin/login');

        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => $email,
            '_password' => $plainPassword,
        ]);

        $client->submit($form);

        $this->assertResponseRedirects('/admin');

        $client->followRedirect();

        $this->assertResponseIsSuccessful();
    }
}
