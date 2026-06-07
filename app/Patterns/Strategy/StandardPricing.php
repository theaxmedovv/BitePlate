<?php

namespace App\Patterns\Strategy;

use App\Models\Order;

class StandardPricing implements PricingStrategyInterface
{
    private const TAX_RATE = 0.20; // 20% VAT

    public function calculate(Order $order): array
    {
        $subtotal = $order->orderItems->sum(fn($item) => $item->unit_price * $item->quantity);
        $discount = 0.00;
        $tax      = round($subtotal * self::TAX_RATE, 2);
        $total    = round($subtotal + $tax, 2);

        return compact('subtotal', 'discount', 'tax', 'total');
    }

    public function getName(): string
    {
        return 'standard';
    }

    public function getDescription(): string
    {
        return 'Standard Pricing (20% VAT)';
    }
}
