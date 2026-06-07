<?php

namespace App\Patterns\Strategy;

use App\Models\Order;

/**
 * Strategy Pattern — PricingStrategyInterface
 *
 * Defines the single method that every pricing algorithm must implement.
 * The Bill class depends only on this interface, never on a concrete
 * strategy, so strategies are swappable at runtime without any change
 * to billing logic (Dependency Inversion Principle).
 */
interface PricingStrategyInterface
{
    /**
     * @return array{subtotal: float, discount: float, tax: float, total: float}
     */
    public function calculate(Order $order): array;

    public function getName(): string;

    public function getDescription(): string;
}
