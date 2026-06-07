<?php

namespace App\Patterns\Decorator;

/**
 * Abstract Decorator — wraps a MenuItemComponent and delegates
 * calls through, letting concrete decorators override selectively.
 */
abstract class MenuItemDecorator implements MenuItemComponent
{
    public function __construct(protected readonly MenuItemComponent $wrapped) {}

    public function getName(): string  { return $this->wrapped->getName(); }
    public function getPrice(): float  { return $this->wrapped->getPrice(); }
    public function getCustomisations(): array { return $this->wrapped->getCustomisations(); }
}
