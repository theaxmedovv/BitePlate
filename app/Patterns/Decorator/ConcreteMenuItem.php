<?php

namespace App\Patterns\Decorator;

use App\Models\MenuItem;

/**
 * Wraps an Eloquent MenuItem record so it can be used as a Component.
 */
class ConcreteMenuItem implements MenuItemComponent
{
    public function __construct(private readonly MenuItem $item) {}

    public function getName(): string  { return $this->item->name; }
    public function getPrice(): float  { return (float) $this->item->base_price; }
    public function getCustomisations(): array { return []; }
}
