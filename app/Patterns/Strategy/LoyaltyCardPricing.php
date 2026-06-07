<?php

namespace App\Patterns\Strategy;

use App\Models\Order;

/**
 * 10% loyalty discount on the subtotal, plus the cheapest beverage is free.
 */
class LoyaltyCardPricing implements PricingStrategyInterface
{
    private const DISCOUNT_RATE = 0.10;
    private const TAX_RATE      = 0.20;

    public function calculate(Order $order): array
    {
        $subtotal = $order->orderItems->sum(fn($item) => $item->unit_price * $item->quantity);

        // 10% off the full subtotal
        $discount = round($subtotal * self::DISCOUNT_RATE, 2);

        // Cheapest beverage is free (additional discount)
        $beveragePrices = $order->orderItems
            ->filter(fn($item) => $item->menuItem->type === 'beverage')
            ->map(fn($item) => $item->unit_price)
            ->sort();

        if ($beveragePrices->isNotEmpty()) {
            $discount += $beveragePrices->first();
        }

        $discountedSubtotal = max(0, $subtotal - $discount);
        $tax   = round($discountedSubtotal * self::TAX_RATE, 2);
        $total = round($discountedSubtotal + $tax, 2);

        return compact('subtotal', 'discount', 'tax', 'total');
    }

    public function getName(): string
    {
        return 'loyalty_card';
    }

    public function getDescription(): string
    {
        return 'Loyalty Card (10% off + free beverage)';
    }
}
