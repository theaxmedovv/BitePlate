<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

class ClearedState implements TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void
    {
        $table->update(['state' => 'occupied', 'customer_name' => $customerName]);
    }

    public function placeOrder(RestaurantTable $table): void
    {
        throw new \LogicException("Table {$table->number} is cleared — seat guests first.");
    }

    public function requestBill(RestaurantTable $table): void
    {
        throw new \LogicException("Table {$table->number} is cleared — no active order.");
    }

    public function clear(RestaurantTable $table): void
    {
        $table->update(['state' => 'free', 'customer_name' => null]);
    }

    public function getLabel(): string { return 'Cleared'; }
    public function getBadgeColour(): string { return 'bg-blue-100 text-blue-800'; }
}
