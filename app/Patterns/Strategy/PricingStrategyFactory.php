<?php

namespace App\Patterns\Strategy;

class PricingStrategyFactory
{
    public static function make(string $name): PricingStrategyInterface
    {
        return match ($name) {
            'happy_hour'     => new HappyHourPricing(),
            'loyalty_card'   => new LoyaltyCardPricing(),
            'group_discount' => new GroupDiscountPricing(),
            default          => new StandardPricing(),
        };
    }

    /** @return array<string, string> slug => display label */
    public static function all(): array
    {
        return [
            'standard'       => 'Standard Pricing (20% VAT)',
            'happy_hour'     => 'Happy Hour (20% off food)',
            'loyalty_card'   => 'Loyalty Card (10% off + free drink)',
            'group_discount' => 'Group Discount (15% off, party 8+)',
        ];
    }
}
