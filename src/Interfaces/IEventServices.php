<?php

namespace App\Interfaces;

use App\Entity\Category;
use App\Entity\Event;

/**
 * Handle event-related operations such as creating, updating, deleting, and retrieving events.
 */
interface IEventServices
{
    /**
     * Create a new event.
     */
    public function create(Event $event): void;
    /**
     * Update an existing event.
     */
    public function update(Event $event): void;
    /**
     * Delete an event.
     */
    public function delete(Event $event): void;
    /**
     * Find an event by its ID.
     */
    public function findBySlug(string $slug): ?Event;
    /**
     * Find all published events.
     */
    public function findAll(): array;
    /**
     * Find events by their category.
     */
    public function findByCategory(Category $category): array;
    /**
     * Toggle the published status of an event.
     *
     * @param Event $event
     * @return void
     */
    public function togglePublish(Event $event): void;
}
