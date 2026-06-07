<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

class OccupiedState implements TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void
    {
        throw new \LogicException("Table {$table->number} is already occupied.");
    }

    public function placeOrder(RestaurantTable $table): void
    {
        // Orders are placed via OrderController — state stays Occupied
    }

    public function requestBill(RestaurantTable $table): void
    {
        $table->update(['state' => 'awaiting_bill']);
    }

    public function clear(RestaurantTable $table): void
    {
        $table->update(['state' => 'free', 'customer_name' => null]);
    }

    public function getLabel(): string { return 'Occupied'; }
    public function getBadgeColour(): string { return 'bg-red-100 text-red-800'; }
}
