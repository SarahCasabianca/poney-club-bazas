<?php

namespace App\Tests\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// FEATURE:LIKE_BUTTON (8/8) - functional tests of BlogController::like (CSRF check and one like per session)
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

        // Read the CSRF token and URL from the data-* attributes of #like-button, like app.js does.
        $crawler = $client->request(
            'GET',
            '/blog/' . $article->getId()
        );

        $button = $crawler->filter('#like-button');

        $token = $button->attr('data-token');
        $url = $button->attr('data-url');

        $this->assertNotEmpty($token);
        $this->assertNotEmpty($url);

        // First like: must be saved (alreadyLiked = false).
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

        // Second like with the same client = same session cookie, so it must be refused.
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

        // The like count must not change.
        $this->assertSame(
            $firstResponse['likes'],
            $secondResponse['likes']
        );
    }
}
