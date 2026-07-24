<?php

namespace App\Interfaces;

use App\Entity\User;

interface IUserServices
{
    /**
     * Create a new user.
     */
    public function create(User $user): void;
}
