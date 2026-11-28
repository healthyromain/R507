<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ContactControllerTest extends WebTestCase
{
    public function testContactFormDisplay(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Formulaire de contact');
    }

    public function testContactFormSubmission(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');

        $client->submitForm('Envoyer', [
            'form[firstName]' => 'John',
            'form[name]' => 'Doe',
            'form[message]' => 'Message de test',
        ]);

        $this->assertResponseRedirects('/');
    }

    public function testContactExport(): void
    {
        $client = static::createClient();

        $client->request('GET', '/export');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'text/csv; charset=utf-8');
        $this->assertStringContainsString('Id;Prénom;Nom;Message;Statut;Date', (string) $client->getResponse()->getContent());
    }
}
