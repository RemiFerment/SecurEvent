<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Interfaces\IUserServices;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

final class UserController extends AbstractController
{
    #[Route('/user/create', name: 'app_user_create')]
    public function create(Request $r, IUserServices $userService): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($r);

        if ($form->isSubmitted() && $form->isValid()) {

            $userService->create($user);
            return $this->redirectToRoute('app_home');
        }

        return $this->render('user/add_user.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
