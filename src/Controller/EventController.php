<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Interfaces\IEventServices;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event/create', name: 'app_event_create')]
    public function create(Request $r, IEventServices $eventService): Response
    {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);

        $form->handleRequest($r);

        if ($form->isSubmitted() && $form->isValid()) {

            $eventService->create($event);
            return $this->redirectToRoute('app_home');
        }

        return $this->render('event/add_event.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/event/details/{slug}', name: 'app_event_show')]
    public function show(IEventServices $eventService, string $slug): Response
    {
        $event = $eventService->findBySlug($slug);

        return $this->render('event/show_event.html.twig', [
            'event' => $event,
        ]);
    }

    #[Route('/event/list', name: 'app_event_list')]
    public function list(IEventServices $eventService): Response
    {
        $events = $eventService->findAll();

        return $this->render('event/list_events.html.twig', [
            'events' => $events,
        ]);
    }
}
