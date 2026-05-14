<?php

namespace App\Tests;

use App\Entity\Category;
use App\Entity\User;
use App\Entity\Event;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use DateTimeImmutable;
use Symfony\Component\HttpFoundation\File\UploadedFile; 
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class EventTest extends WebTestCase
{
    public function testIfCreateEventIsSucessfull(): void
    {
        $client = static::createClient();

        //recup url generator
        $urlGenerator = static::getContainer()->get('router');

        //recup entity manager
        $entityManager = $client->getContainer()->get('doctrine.orm.entity_manager');
        
        //recup user
        $user = $entityManager->find(User::class, 1);

        //recup category
        $category = $entityManager->find(Category::class, 1);

        //login user
        $client->loginUser($user);

        //page de création d'un evenement
        $crawler = $client->request(Request::METHOD_GET, $urlGenerator->generate('event_new'));

        //gèrer le formulaire de création d'un evenement
        $form = $crawler->filter("form[name='event']")->form([
            "event[title]" => "Test Event2",
            "event[description]" => "This is a test event.",
            "event[category]" => $category->getId(),
            "event[startAt]" => DateTimeImmutable::createFromFormat('Y-m-d H:i:s', '2026-12-25 10:10:00')->format('Y-m-d H:i:s'),
            "event[endAt]"=> DateTimeImmutable::createFromFormat('Y-m-d H:i:s', '2026-12-30 23:59:59')->format('Y-m-d H:i:s'),
            "event[location]" => "Test Location",
            "event[capacity]" => 100,
            "event[imageFile]" => new UploadedFile('../../Downloads/test.jpg', 'test.jpg', 'image/jpeg', null, true),

        ]);

        $client->submit($form);

        //gèrer la redirection après la création d'un evenement
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND,"Il doit y avoir une redirection après la création d'un evenement.");
        $this->assertResponseRedirects($urlGenerator->generate('event_index'));

        $client->followRedirect();
        $this->assertRouteSame('event_index');
        $this->assertResponseIsSuccessful();

    }

    public function testIfListEventsIsSuccessful(): void{
        $client = static::createClient();

        $urlGenerator = $client->getContainer()->get('router');
        $entityManager = $client->getContainer()->get('doctrine.orm.entity_manager');
        $user = $entityManager->find(User::class,1);
        $client->loginUser($user);
        
        //envoyer vers une route précise
        $crawler = $client->request(Request::METHOD_GET, $urlGenerator->generate('event_index'));
        $this->assertResponseIsSuccessful("La page /event doit être accessible");

        $this->assertRouteSame("event_index");
    }

    public function testIfUpdateEventsIsSuccessful(): void{
        $client = static::createClient();
        $urlGenerator = $client->getContainer()->get("router");
        $entityManager = $client->getContainer()->get("doctrine.orm.entity_manager");
        $user = $entityManager->find(User::class,1);
        $category = $entityManager->find(Category::class,1);

        $client->loginUser($user);
        $event = $entityManager->getRepository(Event::class)->findOneBy(['creator' => $user]);

        $crawler = $client->request(Request::METHOD_GET, $urlGenerator->generate(
            'event_edit', 
            [
                'id'=> $event->getId()
            ]
            ));
        $this->assertResponseIsSuccessful('La page de modification doit être accessible');
        $this->assertSelectorTextContains('h1',"Modifier l'événement");
        
        $form = $crawler->filter("form[name='event']")->form([
            "event[title]" => "Event modifié",
            "event[description]" => "This is a modified event.",
            "event[category]" => $category->getId(),
            "event[startAt]" => DateTimeImmutable::createFromFormat('Y-m-d H:i:s', '2026-12-20 10:10:00')->format('Y-m-d H:i:s'),
            "event[endAt]"=> DateTimeImmutable::createFromFormat('Y-m-d H:i:s', '2026-12-30 23:59:59')->format('Y-m-d H:i:s'),
            "event[location]" => "Test Location",
            "event[capacity]" => 100,
            "event[imageFile]" => new UploadedFile('../../Downloads/test.jpg', 'test.jpg', 'image/jpeg', null, true),
            
        ]);
        
        $client->submit($form);
        
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND, "La soumission devrais faire eune redirection");
        $client->followRedirect();
        $this->assertRouteSame('event_index');
        $this->assertSelectorTextContains('h1',"Événements");
    }

    public function testIfDeleteEventIsSuccessful():void{
        
        $client = static::createClient();
        $urlGenerator = $client->getContainer()->get("router");
        $entityManager = $client->getContainer()->get("doctrine.orm.entity_manager");
        $user = $entityManager->find(User::class,1);
        $category = $entityManager->find(Category::class,1);

        $client->loginUser($user);
        $event = $entityManager->getRepository(Event::class)->findOneBy(['creator' => $user]);

        $this->assertInstanceOf(Event::class, $event);
        $crawler = $client->request(Request::METHOD_POST,$urlGenerator->generate('event_delete', [
            'id'=> $event->getId(),
        ] ));

        
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND, "La suppression devrais faire eune redirection");
        $client->followRedirect();
        $this->assertRouteSame('event_index');
        $this->assertSelectorTextContains('h1',"Événements");

    }
}
