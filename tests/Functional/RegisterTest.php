<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;


class RegisterTest extends WebTestCase
{
    public function testIfRegistrationIsSuccessful(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/inscription');
        $email = sprintf('abdallah.sow+%s@gmail.com', uniqid());

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Inscription');
        
        //récupérer le formulaire d'inscription
        $submitButton = $crawler->selectButton('S\'inscrire');
        $form = $submitButton->form();
        $this->assertNotNull($submitButton, "Le bouton d'inscription doit être présent sur la page d'inscription.");
        $this->assertNotNull($form, "Le formulaire d'inscription doit être présent sur la page d'inscription.");

        //remplir le formulaire
        $form["registration_form[firstName]"] = "Grand";
        $form["registration_form[lastName]"] = "laye";
        $form["registration_form[email]"] = $email;
        $form["registration_form[address]"] = "Paris";
        $form["registration_form[plainPassword][first]"] = "password123";
        $form["registration_form[plainPassword][second]"] = "password123";
        $form["registration_form[agreeTerms]"] = true;

        $client->submit($form);
        //Vérifier les status de la réponse
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND, "Après une inscription réussie, la réponse doit être une redirection (302).");

        //Vérifier la redirection vers la page de connexion
        $client->followRedirect();
        $this->assertSelectorTextContains('h1', 'Connexion');

    }
}
