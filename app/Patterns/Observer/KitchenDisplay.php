<?php

namespace App\Patterns\Observer;

use App\Models\BpNotification;

/**
 * ConcreteObserver — sends new order events to the kitchen display screen.
 */
class KitchenDisplay implements ObserverInterface
{
    public function update(string $eventType, array $data): void
    {
        if (!in_array($eventType, ['order_sent_to_kitchen', 'allergy_alert'])) {
            return;
        }

        $message = $eventType === 'allergy_alert'
            ? "⚠ ALLERGY — Order #{$data['order_id']}: {$data['allergens']}"
            : "NEW ORDER #{$data['order_id']} — Table {$data['table']} ({$data['items']} item(s))";

        BpNotification::create([
            'type'           => $eventType,
            'message'        => $message,
            'recipient_role' => 'kitchen',
            'order_id'       => $data['order_id'],
        ]);
    }
}
