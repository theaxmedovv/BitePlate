<?php

namespace App\Patterns\Observer;

use App\Models\BpNotification;

/**
 * ConcreteObserver — logs events to the manager's notification feed,
 * including allergy alerts which require immediate manager attention.
 */
class ManagerDashboard implements ObserverInterface
{
    public function update(string $eventType, array $data): void
    {
        $message = match ($eventType) {
            'allergy_alert'  => "⚠ ALLERGY ALERT — Order #{$data['order_id']} Table {$data['table']}: {$data['allergens']}",
            'order_cancelled'=> "Order #{$data['order_id']} cancelled after kitchen dispatch.",
            'order_billed'   => "Order #{$data['order_id']} billed. Total: £{$data['total']}",
            default          => "Order #{$data['order_id']}: {$eventType}",
        };

        BpNotification::create([
            'type'           => $eventType,
            'message'        => $message,
            'recipient_role' => 'manager',
            'order_id'       => $data['order_id'],
        ]);
    }
}
