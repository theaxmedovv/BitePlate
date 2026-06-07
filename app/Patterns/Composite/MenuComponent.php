<?php

namespace App\Patterns\Composite;

/**
 * Composite Pattern — Component
 *
 * Both individual dishes (Leaf) and combo meals (Composite) implement
 * this, so the billing and kitchen routing code can treat them uniformly
 * with a single display() and getPrice() call.
 */
interface MenuComponent
{
    public function getPrice(): float;

    public function display(int $depth = 0): string;

    public function isComposite(): bool;
}
