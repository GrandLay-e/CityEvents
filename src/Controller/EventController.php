<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Form\EventType;
use App\Repository\CategoryRepository;
use App\Repository\DepartementRepository;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/event')]
class EventController extends AbstractController
{
    #[Route('/', name: 'event_index', methods: ['GET'])]
    public function index(EventRepository $repo, CategoryRepository $category, DepartementRepository $departementRepo, Request $request): Response
    {
        $selectedCategory = trim((string) $request->query->get('category', ''));
        $selectedCity = trim((string) $request->query->get('ville', ''));
        $selectedDepartement = trim((string) $request->query->get('departement', ''));
        $search = trim((string) $request->query->get('search', ''));

        $categoryEntity = null;
        if ($selectedCategory !== '') {
            $categoryEntity = $category->findOneBy(['label' => $selectedCategory]);
        }

        $departementEntity = null;
        if ($selectedDepartement !== '') {
            $departementEntity = $departementRepo->find($selectedDepartement);
        }

        if (($selectedCategory !== '' && $categoryEntity === null) || ($selectedDepartement !== '' && $departementEntity === null)) {
            $events = [];
        } else {
            $events = $repo->findForIndexWithParticipationStats(
                $categoryEntity,
                $selectedCity !== '' ? $selectedCity : null,
                $departementEntity,
                $search !== '' ? $search : null
            );
        }

        $categories = $category->findAll();
        $locations = array_column($repo->findVilles(), 'city');
        $departements = $departementRepo->findAll();
        return $this->render('event/index.html.twig', [
            'events' => $events,
            'categories' => $categories,
            'villes' => $locations,
            'departements' => $departements,
            'selectedCategory' => $selectedCategory,
            'selectedCity' => $selectedCity,
            'selectedDepartement' => $selectedDepartement,
        ]);
    }

    #[Route('/new', name: 'event_new', methods: ['GET','POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour créer un événement.');
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $image = $form->get('imageFile')->getData();
            $category = $form->get('category')->getData();
            if ($image) {
                $originalFilename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = transliterator_transliterate('Any-Latin; Latin-ASCII; [^A-Za-z0-9_] remove; Lower()', $originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$image->guessExtension();
                $image->move($this->getParameter('events_images_directory'),
                    $newFilename
                );
                // Store a public web path, not a server file-system path.
                $event->setImage('uploads/images/events/'.$newFilename);
            }
            $event->setCategory($category);
            $event->setCreator($user);
//
//            $em->persist($event);
//            $em->flush();
            try {
                $em->persist($event);
                $em->flush();
            } catch (\Throwable $e) {
                dump($e->getMessage());
                dump($e->getTraceAsString());
                throw $e;
            }

            return $this->redirectToRoute('event_index');
        }

        return $this->render('event/new.html.twig', [
            'event' => $event,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'event_show', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function show(Event $event): Response
    {

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'participations' => $event->getUsers()
        ]);
    }

    #[Route('/{id}/edit', name: 'event_edit', methods: ['GET','POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Event $event, EntityManagerInterface $em, CategoryRepository $categ): Response
    {
        $categories = $categ->findAll();
        $currentUser = $this->getUser();
        if ($currentUser != $event->getCreator() && !$this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('event_index');
        }
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('event_index');
        }

        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'categories' => $categories,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'event_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Event $event, EntityManagerInterface $em): Response
    {
        $currentUser = $this->getUser();
        if ($currentUser != $event->getCreator() && !$this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('event_index');
        }
        if ($this->isCsrfTokenValid('delete'.$event->getId(), $request->request->get('_token'))) {
            $em->remove($event);
            $em->flush();
        }

        return $this->redirectToRoute('event_index');
    }

    #[Route('/{id}/participate', name: 'event_participate', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function participate(Request $request, Event $event, EntityManagerInterface $em): Response
    {
        // Vérifier si l'événement a déjà commencé
        $now = new \DateTime();
        if ($event->getStartAt() <= $now) {
            $this->addFlash('error', 'Les inscriptions ne sont plus possibles. L\'événement a déjà commencé.');
            return $this->redirectToRoute('event_show', [
                'id' => $event->getId(),
            ]);
        }

        if ($this->isCsrfTokenValid('participate'.$event->getId(), $request->request->get('_token'))) {
            $user = $this->getUser();
            try {
                $event->addUser($user);
                $em->persist($event);
                $em->flush();
                $this->addFlash('success', 'Votre participation a bien ete enregistree.');
            } catch (\InvalidArgumentException $e) {
                $this->addFlash('error', $e->getMessage());
            }
             catch (\Throwable $e) {
                dump($e->getMessage());
                dump($e->getTraceAsString());
                throw $e;
            }
        //     if ($event->addUser($user)) {
        //         $em->persist($event);
        //         $em->flush();
        //         $this->addFlash('success', 'Votre participation a bien ete enregistree.');
        //     } else {
        //         $this->addFlash('error', 'Vous participez deja a cet evenement.');
        //     }
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }
        return $this->redirectToRoute('event_show', [
            'id' => $event->getId(),
            ]);
    }

    #[Route('/{id}/unparticipate', name: 'event_unparticipate', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function unparticipate(Request $request, Event $event, EntityManagerInterface $em): Response
    {
        // Vérifier si l'événement a déjà commencé
        $now = new \DateTime();
        if ($event->getStartAt() <= $now) {
            $this->addFlash('error', 'Les inscriptions ne peuvent plus être modifiées. L\'événement a déjà commencé.');
            return $this->redirectToRoute('event_show', [
                'id' => $event->getId(),
            ]);
        }

        if ($this->isCsrfTokenValid('unparticipate'.$event->getId(), $request->request->get('_token'))) {
            $user = $this->getUser();
            if ($event->removeUser($user)) {
                $em->flush();
                $this->addFlash('success', 'Vous ne participez plus a cet evenement.');
            } else {
                $this->addFlash('error', 'Vous n\'etes pas inscrit a cet evenement.');
            }

        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }
        return $this->redirectToRoute('event_show', [
            'id' => $event->getId(),
            ]);
    }


}
