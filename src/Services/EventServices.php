<?php

namespace App\Services;

use Doctrine\ORM\EntityManagerInterface;
use App\Interfaces\IEventServices;
use App\Entity\Event;
use App\Entity\Category;
use App\Helper\Helper;
use App\Repository\EventRepository;

final class EventServices implements IEventServices
{
    public function __construct(private readonly EntityManagerInterface $em, private readonly EventRepository $er) {}

    public function create(Event $event): void
    {
        $event->setSlug(Helper::generateSlug($event->getTitle()));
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
        $event = $this->er->findOneBy(['slug' => $slug]);
        return $event;
    }

    public function findAll(): array
    {
        return $this->er->findAll();
    }

    public function findByCategory(Category $category): array
    {
        return $this->er->findBy(['category' => $category]);
    }

    public function togglePublish(Event $event): void
    {
        $event->setIsPublished(!$event->isPublished());
        $this->em->persist($event);
        $this->em->flush();
    }
}
