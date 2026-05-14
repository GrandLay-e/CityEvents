<?php

namespace App\Controller\Admin;

use App\Repository\CategoryRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    #[Route('/', name: 'admin', methods: ['GET'])]
    public function index(
        UserRepository $userRepo,
        EventRepository $eventRepo,
        CategoryRepository $categoryRepo
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'userCount' => count($userRepo->findAll()),
            'eventCount' => count($eventRepo->findAll()),
            'categoryCount' => count($categoryRepo->findAll()),
        ]);
    }
}
