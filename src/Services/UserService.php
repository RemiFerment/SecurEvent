<?php

namespace App\Services;

use App\Interfaces\IUserService;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class UserService implements IUserService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function create(User $user): void
    {
        $this->em->persist($user);
        $this->em->flush();
    }
}
