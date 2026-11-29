<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PublicPagesTest extends WebTestCase
{
    public function testPublicPagesAreAccessible(): void
    {
        $client = static::createClient();

        $pages = [
            '/',
            '/cavalerie',
            '/tarifs',
            '/blog',
            '/contact',
            '/mentions-legales',
        ];

        foreach ($pages as $page) {
            $client->request('GET', $page);

            $this->assertResponseIsSuccessful(
                sprintf('La page %s doit être accessible.', $page)
            );
        }
    }
}
