<?php

namespace App\Patterns\Factory;

use App\Models\MenuItem;

/**
 * Factory Method Pattern — MenuItemFactoryInterface
 *
 * Delegates the creation of MenuItem subtype objects to subclass factories.
 * Adding a new item type (e.g. SpecialMenuItem) requires only a new factory
 * class — no modifications to existing code.
 */
interface MenuItemFactoryInterface
{
    public function create(string $name, float $price, string $description, array $allergens = []): MenuItem;

    public function getType(): string;
}
