<?php

namespace App\Interfaces;

use App\Entity\User;

interface IUserService
{
    /**
     * Create a new user.
     */
    public function create(User $user): void;
}
