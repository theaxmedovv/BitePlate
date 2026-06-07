<?php

namespace App\Patterns\Factory;

use App\Models\MenuItem;

class ComboFactory implements MenuItemFactoryInterface
{
    public function create(string $name, float $price, string $description, array $allergens = []): MenuItem
    {
        return MenuItem::create([
            'name'        => $name,
            'type'        => 'combo',
            'base_price'  => $price,
            'description' => $description,
            'allergens'   => $allergens,
        ]);
    }

    public function getType(): string { return 'combo'; }
}
