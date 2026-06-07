<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

class FreeState implements TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void
    {
        $table->update(['state' => 'occupied', 'customer_name' => $customerName]);
    }

    public function placeOrder(RestaurantTable $table): void
    {
        throw new \LogicException("Cannot place an order: table {$table->number} has no guests.");
    }

    public function requestBill(RestaurantTable $table): void
    {
        throw new \LogicException("Cannot request bill: table {$table->number} is free.");
    }

    public function clear(RestaurantTable $table): void
    {
        // Already free — idempotent no-op
    }

    public function getLabel(): string { return 'Free'; }
    public function getBadgeColour(): string { return 'bg-green-100 text-green-800'; }
}
