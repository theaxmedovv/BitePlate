<?php

namespace App\Patterns\Observer;

/**
 * Observer Pattern — ObserverInterface
 *
 * Any class that needs to react to order-status changes implements this.
 * New recipients (e.g. WhatsApp notifier) can be added without touching
 * the Order class — satisfying the Open/Closed Principle.
 */
interface ObserverInterface
{
    public function update(string $eventType, array $data): void;
}
