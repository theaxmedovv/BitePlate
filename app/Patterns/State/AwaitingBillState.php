<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

class AwaitingBillState implements TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void
    {
        throw new \LogicException("Table {$table->number} is awaiting bill — cannot seat new guests.");
    }

    public function placeOrder(RestaurantTable $table): void
    {
        throw new \LogicException("Table {$table->number} is awaiting bill — no new orders accepted.");
    }

    public function requestBill(RestaurantTable $table): void
    {
        // Already in awaiting_bill — idempotent no-op
    }

    public function clear(RestaurantTable $table): void
    {
        $table->update(['state' => 'free', 'customer_name' => null]);
    }

    public function getLabel(): string { return 'Awaiting Bill'; }
    public function getBadgeColour(): string { return 'bg-orange-100 text-orange-800'; }
}
