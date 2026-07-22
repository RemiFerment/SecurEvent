<?php

namespace App\Services;

use Doctrine\ORM\EntityManagerInterface;
use App\Interfaces\IEventServices;
use App\Entity\Event;
use App\Entity\Category;

final class EventServices implements IEventServices
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function create(Event $event): void
    {
        $this->em->persist($event);
        $this->em->flush();
    }

    public function update(Event $event): void
    {
        $this->em->persist($event);
        $this->em->flush();
    }

    public function delete(Event $event): void
    {
        $this->em->remove($event);
        $this->em->flush();
    }

    public function findBySlug(string $slug): ?Event
    {
        return new Event(); // Placeholder return
    }

    public function findAll(): array
    {
        return []; // Placeholder return
    }

    public function findByCategory(Category $category): array
    {
        return []; // Placeholder return
    }
}
