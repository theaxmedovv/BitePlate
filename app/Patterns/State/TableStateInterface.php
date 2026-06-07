<?php

namespace App\Patterns\State;

use App\Models\RestaurantTable;

/**
 * State Pattern — TableStateInterface
 *
 * Each concrete state encapsulates what is allowed in that state and
 * what the next legal transition is.  The Table model delegates every
 * lifecycle action to its current state object, so state-transition
 * rules are never scattered across the controller layer.
 */
interface TableStateInterface
{
    public function seat(RestaurantTable $table, string $customerName): void;

    public function placeOrder(RestaurantTable $table): void;

    public function requestBill(RestaurantTable $table): void;

    public function clear(RestaurantTable $table): void;

    public function getLabel(): string;

    public function getBadgeColour(): string; // Tailwind colour class
}
