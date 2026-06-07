<?php

namespace App\Patterns\Observer;

use App\Models\BpNotification;

/**
 * ConcreteObserver — persists a notification row for the waiter role
 * whenever an order status changes (e.g. "Order #5 is ready to serve").
 */
class WaiterNotifier implements ObserverInterface
{
    public function update(string $eventType, array $data): void
    {
        $message = match ($eventType) {
            'order_ready'    => "Order #{$data['order_id']} (Table {$data['table']}) is READY — please collect.",
            'order_cancelled'=> "Order #{$data['order_id']} has been CANCELLED.",
            default          => "Order #{$data['order_id']}: {$eventType}",
        };

        BpNotification::create([
            'type'           => $eventType,
            'message'        => $message,
            'recipient_role' => 'waiter',
            'order_id'       => $data['order_id'],
        ]);
    }
}
