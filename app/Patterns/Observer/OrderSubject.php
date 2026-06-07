<?php

namespace App\Patterns\Observer;

/**
 * ConcreteSubject — maintains the observer list and fires events.
 * Composed into the OrderService rather than extending Eloquent,
 * keeping pattern logic separate from the persistence model.
 */
class OrderSubject implements SubjectInterface
{
    /** @var ObserverInterface[] */
    private array $observers = [];

    public function attach(ObserverInterface $observer): void
    {
        $this->observers[] = $observer;
    }

    public function detach(ObserverInterface $observer): void
    {
        $this->observers = array_filter(
            $this->observers,
            fn($o) => $o !== $observer
        );
    }

    public function notifyObservers(string $eventType, array $data): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($eventType, $data);
        }
    }
}
