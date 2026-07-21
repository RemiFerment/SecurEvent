<?php

namespace App\Controller;

use App\Entity\Event;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event/add', name: 'app_event_add', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $test = new Event();
        $test->setTitle("test")
            ->setDescription("test")
            ->setBeginDate(new \DateTime())
            ->setPlace("test")
            ->setIsPublished(true);

        $em->persist($test);
        $em->flush();

        return new Response('Event created');
    }
    #[Route('/event/{id}', name: 'app_event_show', methods: ['GET'])]
    public function show(Event $event): Response
    {
        if (!$event) {
            throw $this->createNotFoundException('Event not found');
        }

        return new Response('Event: ' . $event->getTitle());
    }
}
