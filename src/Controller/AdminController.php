<?php

namespace App\Controller;

use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(EventRepository $eventRepository, UserRepository $usersRepository): Response
    {
        $events = $eventRepository->findAll();
        // a refacto (pas sécurisé :( )
        $users = $usersRepository->findAll();
        return $this->render('admin/index.html.twig', [
            'events' => $events,
            'users' => $users
        ]);
    }
    #[Route('/admin/events', name: 'app_admin_events')]
    #[IsGranted('ROLE_ADMIN')]
    public function handleEvents(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll();
        return $this->render('admin/events.html.twig', [
            'events' => $events
        ]);
    }
}
