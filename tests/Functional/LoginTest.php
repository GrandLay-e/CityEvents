<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class LoginTest extends WebTestCase
{
    public function testIfLoginIsSuccessful(): void
    {
        $client = static::createClient();
        $crawler = $client->request("GET","/login");

        //get route by urlGenerator 
        $urlGenerator = static::getContainer()->get('router');
        $loginUrl = $urlGenerator->generate('app_login');
        $this->assertEquals('/login', $loginUrl, "La route de connexion doit être accessible via le nom de route 'app_login'.");

        //Formulaire de connexion
        $form = $crawler->filter("form[name='login_form']")->form([
            "email" => "abdallah.sow@gmail.com",
            "password" => "password123"
        ]);

        $client->submit($form);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND, "Après une connexion réussie, la réponse doit être une redirection (302).");
        $client->followRedirect();
        $this->assertRouteSame('app_home', [], "Après une connexion réussie, l'utilisateur doit être redirigé vers la page d'accueil.");
    }

    public function testIfLoginFailsWithInvalidCredentials(): void
    {
        $client = static::createClient();
        $crawler = $client->request("GET","/login");

        //Formulaire de connexion
        $form = $crawler->filter("form[name='login_form']")->form([
            "email" => "abdallah.sow@gmail.com",
            "password" => "wrongpassword"
        ]);

        $client->submit($form);
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND, "Après une tentative de connexion échouée, la réponse doit être une redirection (302).");
        $client->followRedirect();
        $this->assertRouteSame('app_login', [], "Après une tentative de connexion échouée, l'utilisateur doit rester sur la page de connexion.");
        $this->assertSelectorExists('.alert-danger', "Après une tentative de connexion échouée, un message d'erreur doit être affiché.");
    }

}
