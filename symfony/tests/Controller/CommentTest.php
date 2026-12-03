<?php

namespace App\Tests\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// FEATURE:COMMENTS (10/10) - functional tests: form displayed, valid comment saved, invalid comment rejected (422)
class CommentTest extends WebTestCase
{
    public function testCommentFormIsDisplayed(): void
    {
        $client = static::createClient();

        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article);

        $crawler = $client->request(
            'GET',
            '/blog/' . $article->getId()
        );

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains(
            '#comment-form-title',
            'Laisser un commentaire'
        );

        $this->assertCount(
            1,
            $crawler->filter('form')
        );
    }

    public function testValidCommentCanBePublished(): void
    {
        $client = static::createClient();

        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article);

        $crawler = $client->request(
            'GET',
            '/blog/' . $article->getId()
        );

        $form = $crawler->selectButton('Envoyer')->form([
            'comment[pseudo]' => 'Testeur',
            'comment[content]' => 'Ceci est un commentaire de test.',
        ]);

        $client->submit($form);

        // Success = redirect to the article page (redirect after POST in BlogController::show).
        $this->assertResponseRedirects(
            '/blog/' . $article->getId()
        );

        $client->followRedirect();

        $this->assertResponseIsSuccessful();

        $this->assertSelectorTextContains(
            '.comment:last-child',
            'Ceci est un commentaire de test.'
        );
    }

    public function testInvalidCommentIsNotPublished(): void
    {
        $client = static::createClient();

        $article = static::getContainer()
            ->get(ArticleRepository::class)
            ->findOneBy([]);

        $this->assertNotNull($article);

        $crawler = $client->request(
            'GET',
            '/blog/' . $article->getId()
        );

        $form = $crawler->selectButton('Envoyer')->form([
            'comment[pseudo]' => '',
            'comment[content]' => '',
        ]);

        $client->submit($form);

        // Symfony answers 422 when a submitted form is invalid; the Assert messages of Comment must be shown.
        $this->assertResponseStatusCodeSame(422);

        $this->assertSelectorTextContains(
            '#comment-form',
            'Merci d’indiquer un pseudo.'
        );

        $this->assertSelectorTextContains(
            '#comment-form',
            'Merci d’écrire un commentaire.'
        );
    }
}
