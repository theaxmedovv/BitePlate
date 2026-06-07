<?php

namespace App\Patterns\Strategy;

use App\Models\Order;

/**
 * 15% group discount applied when party size ≥ 8.
 */
class GroupDiscountPricing implements PricingStrategyInterface
{
    private const DISCOUNT_RATE = 0.15;
    private const TAX_RATE      = 0.20;

    public function calculate(Order $order): array
    {
        $subtotal = $order->orderItems->sum(fn($item) => $item->unit_price * $item->quantity);
        $discount = round($subtotal * self::DISCOUNT_RATE, 2);

        $discountedSubtotal = $subtotal - $discount;
        $tax   = round($discountedSubtotal * self::TAX_RATE, 2);
        $total = round($discountedSubtotal + $tax, 2);

        return compact('subtotal', 'discount', 'tax', 'total');
    }

    public function getName(): string
    {
        return 'group_discount';
    }

    public function getDescription(): string
    {
        return 'Group Discount (15% off for parties of 8+)';
    }
}
