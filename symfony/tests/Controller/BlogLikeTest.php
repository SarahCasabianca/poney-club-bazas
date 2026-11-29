<?php

namespace App\Tests\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BlogLikeTest extends WebTestCase
{
    public function testLikeWithInvalidCsrfTokenReturns403(): void
    {
        $client = static::createClient();

        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article);

        $client->request(
            'POST',
            '/blog/' . $article->getId() . '/like',
            ['_token' => 'invalid-token']
        );

        $this->assertResponseStatusCodeSame(403);
    }

    public function testLikeCanOnlyBeAddedOncePerSession(): void
    {
        $client = static::createClient();

        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article);

        // Récupération du jeton CSRF depuis la page de l'article.
        $crawler = $client->request(
            'GET',
            '/blog/' . $article->getId()
        );

        $button = $crawler->filter('#like-button');

        $token = $button->attr('data-token');
        $url = $button->attr('data-url');

        $this->assertNotEmpty($token);
        $this->assertNotEmpty($url);

        // Premier like.
        $client->request('POST', $url, [
            '_token' => $token,
        ]);

        $this->assertResponseIsSuccessful();

        $firstResponse = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertTrue($firstResponse['success']);
        $this->assertFalse($firstResponse['alreadyLiked']);

        // Deuxième tentative avec la même session.
        $client->request('POST', $url, [
            '_token' => $token,
        ]);

        $this->assertResponseIsSuccessful();

        $secondResponse = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertTrue($secondResponse['success']);
        $this->assertTrue($secondResponse['alreadyLiked']);

        // Le nombre de likes ne doit pas augmenter.
        $this->assertSame(
            $firstResponse['likes'],
            $secondResponse['likes']
        );
    }
}
