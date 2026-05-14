<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
// use App\Repository\CategoryRepository;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EventRepository $eventRepository, CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();
        usort($categories, static function ($left, $right) {
            return $right->getEvents()->count() <=> $left->getEvents()->count();
        });

        $incomingEvents = $eventRepository->findIncomingEvents();

        $popularEvents = $incomingEvents;
        usort($popularEvents, static function ($left, $right) {
            return $right->getUsers()->count() <=> $left->getUsers()->count();
        });
        $popularEvents = array_slice($popularEvents, 0, 6);

        $upcomingEvents = array_slice($incomingEvents, 0, 9);

        return $this->render('home/index.html.twig', [
            'categories' => $categories,
            'popularEvents' => $popularEvents,
            'upcomingEvents' => $upcomingEvents,
            'events' => $incomingEvents,
        ]);
    }
}
