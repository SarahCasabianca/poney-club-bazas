<?php

namespace App\Tests\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BlogControllerTest extends WebTestCase
{
    public function testBlogPageIsAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/blog');

        $this->assertResponseIsSuccessful();
    }

    public function testExistingArticleIsAccessible(): void
    {
        $client = static::createClient();

        // Récupération d'un article dans la base de test
        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article, 'Un article doit exister dans la base de test.');

        $client->request('GET', '/blog/' . $article->getId());

        $this->assertResponseIsSuccessful();
    }

    public function testNonExistingArticleReturns404(): void
    {
        $client = static::createClient();

        $client->request('GET', '/blog/999999');

        $this->assertResponseStatusCodeSame(404);
    }
}
