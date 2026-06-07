<?php

namespace App\Patterns\Decorator;

/**
 * Decorator Pattern — Component interface.
 *
 * Both the concrete MenuItem wrapper and all decorators implement this,
 * allowing decorators to be stacked transparently:
 *   $item = new AllergenFlagDecorator(new ExtraToppingDecorator($base));
 */
interface MenuItemComponent
{
    public function getName(): string;

    public function getPrice(): float;

    /** Returns a list of customisation descriptors for display/kitchen use */
    public function getCustomisations(): array;
}
