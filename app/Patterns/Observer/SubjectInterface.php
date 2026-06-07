<?php

namespace App\Patterns\Observer;

interface SubjectInterface
{
    public function attach(ObserverInterface $observer): void;

    public function detach(ObserverInterface $observer): void;

    public function notifyObservers(string $eventType, array $data): void;
}
