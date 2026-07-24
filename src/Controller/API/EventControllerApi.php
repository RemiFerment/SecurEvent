<?php
namespace App\Controller\API;

use App\Entity\Event;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class EventControllerApi extends AbstractController{
    #[Route(path:"api/events", name:"api_create_event", methods: ["POST"])]
    public function apiCreateEvent(EntityManagerInterface $emi, Request $req, SerializerInterface $si, ValidatorInterface $validator): JsonResponse{
        $json = $req->getContent();
        $event = $si->deserialize($json, Event::class,"json",['groups' => ['api_create_event']]);
        $errors = $validator->validate($event);
        if(count($errors) > 0){
            return $this->json($errors,400);
        }
        $emi->persist($event);
        $emi->flush();
        return $this->json(data:'success',status:201);
    }
    #[Route(path:'/api/events', name:'app_event_get_all', methods: ['GET'])]
    public function apiGetEvent(EventRepository $eventRepository):JsonResponse{
        $json = $eventRepository->findAll();
        return $this->json($json,200);
    }
    
    #[Route(path:'/api/events/published', name:'app_event_get_published', methods: ['GET'])]
    public function apiGetPublishedEvent(EventRepository $eventRepository):JsonResponse{
        $json = $eventRepository->findEventPlublished();
        return $this->json($json,200);
    }
}