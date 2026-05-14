<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomePageTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();

        $register = $crawler->selectLink('Inscription');
        $this->assertEquals(1, count($register), "Le lien d'inscription doit être présent sur la page d'accueil.");
        
        $login = $crawler->selectLink('Connexion');
        $this->assertEquals(1, count($login), "Le lien de connexion doit être présent sur la page d'accueil.");
        
        $this->assertSelectorTextContains('h1', 'Bienvenue sur City Events');
    }
}
