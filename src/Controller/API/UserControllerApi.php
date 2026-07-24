<?php

namespace App\Controller\API;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Event;
use Symfony\Component\Routing\Attribute\Route;

final class UserControllerApi extends AbstractController
{
    #[Route('/api/users', name: 'api_all_users', methods: ['GET'])]
    public function GetUsers(EntityManagerInterface $em): JsonResponse
    {
        $events = $em->getRepository(Event::class)->findAll();
        return $this->json($events, 200, context: ['groups' => ['api_user_read']]);
    }
}
