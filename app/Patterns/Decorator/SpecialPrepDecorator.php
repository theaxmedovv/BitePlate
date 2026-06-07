<?php

namespace App\Patterns\Decorator;

/**
 * ConcreteDecorator — special preparation instruction (e.g. "well done", "no onion").
 */
class SpecialPrepDecorator extends MenuItemDecorator
{
    public function __construct(
        MenuItemComponent $wrapped,
        private readonly string $instruction
    ) {
        parent::__construct($wrapped);
    }

    public function getName(): string
    {
        return $this->wrapped->getName() . " [{$this->instruction}]";
    }

    public function getCustomisations(): array
    {
        return array_merge($this->wrapped->getCustomisations(), [
            ['type' => 'special_prep', 'name' => $this->instruction, 'price' => 0],
        ]);
    }
}
