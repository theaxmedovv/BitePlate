<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

class ReservedState implements TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void
    {
        $table->update(['state' => 'occupied', 'customer_name' => $customerName]);
    }

    public function placeOrder(RestaurantTable $table): void
    {
        throw new \LogicException("Cannot place order: table {$table->number} is reserved but not yet seated.");
    }

    public function requestBill(RestaurantTable $table): void
    {
        throw new \LogicException("Cannot request bill: table {$table->number} is not occupied.");
    }

    public function clear(RestaurantTable $table): void
    {
        $table->update(['state' => 'free', 'customer_name' => null]);
    }

    public function getLabel(): string { return 'Reserved'; }
    public function getBadgeColour(): string { return 'bg-yellow-100 text-yellow-800'; }
}
