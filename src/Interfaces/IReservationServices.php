<?php

namespace App\Interfaces;

use App\Entity\Reservation;

interface IReservationServices
{
    /**
     * Create a new reservation.
     */
    public function create(Reservation $reservation): void;
}
