<?php

namespace App\Patterns\Composite;

/**
 * Composite Pattern — Leaf node representing a single dish.
 */
class DishLeaf implements MenuComponent
{
    public function __construct(
        private readonly string $name,
        private readonly float  $price
    ) {}

    public function getPrice(): float { return $this->price; }

    public function display(int $depth = 0): string
    {
        return str_repeat('  ', $depth) . "- {$this->name}: £" . number_format($this->price, 2);
    }

    public function isComposite(): bool { return false; }
}
