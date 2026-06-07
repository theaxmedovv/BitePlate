<?php

namespace App\Patterns\Strategy;

use App\Models\Order;

/**
 * 20% discount applied to all food items; beverages at full price.
 * Active Monday–Friday 15:00–17:00 (Happy Hour window).
 */
class HappyHourPricing implements PricingStrategyInterface
{
    private const DISCOUNT_RATE = 0.20;
    private const TAX_RATE      = 0.20;

    public function calculate(Order $order): array
    {
        $subtotal = 0.0;
        $discount = 0.0;

        foreach ($order->orderItems as $item) {
            $lineTotal = $item->unit_price * $item->quantity;
            $subtotal += $lineTotal;

            // Beverages are excluded from the Happy Hour discount
            if ($item->menuItem->type !== 'beverage') {
                $discount += round($lineTotal * self::DISCOUNT_RATE, 2);
            }
        }

        $discountedSubtotal = $subtotal - $discount;
        $tax   = round($discountedSubtotal * self::TAX_RATE, 2);
        $total = round($discountedSubtotal + $tax, 2);

        return compact('subtotal', 'discount', 'tax', 'total');
    }

    public function getName(): string
    {
        return 'happy_hour';
    }

    public function getDescription(): string
    {
        return 'Happy Hour (20% off food, Mon-Fri 15:00–17:00)';
    }
}
