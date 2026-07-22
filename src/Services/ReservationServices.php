<?php

namespace App\Services;

use App\Interfaces\IReservationServices;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;

final class ReservationServices implements IReservationServices
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function create(Reservation $reservation): void
    {
        $this->em->persist($reservation);
        $this->em->flush();
    }
}
