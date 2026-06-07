<?php

namespace App\Patterns\Decorator;

/**
 * ConcreteDecorator — adds a named topping and its price to the item.
 */
class ExtraToppingDecorator extends MenuItemDecorator
{
    public function __construct(
        MenuItemComponent $wrapped,
        private readonly string $toppingName,
        private readonly float  $toppingPrice
    ) {
        parent::__construct($wrapped);
    }

    public function getName(): string
    {
        return $this->wrapped->getName() . " + {$this->toppingName}";
    }

    public function getPrice(): float
    {
        return $this->wrapped->getPrice() + $this->toppingPrice;
    }

    public function getCustomisations(): array
    {
        return array_merge($this->wrapped->getCustomisations(), [
            ['type' => 'topping', 'name' => $this->toppingName, 'price' => $this->toppingPrice],
        ]);
    }
}
