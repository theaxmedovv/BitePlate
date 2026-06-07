<?php

namespace App\Patterns\Decorator;

/**
 * ConcreteDecorator — attaches an allergen warning to the item.
 * No price change; purely a metadata/display decorator.
 */
class AllergenFlagDecorator extends MenuItemDecorator
{
    public function __construct(
        MenuItemComponent $wrapped,
        private readonly string $allergenNote
    ) {
        parent::__construct($wrapped);
    }

    public function getName(): string
    {
        return $this->wrapped->getName() . " [⚠ {$this->allergenNote}]";
    }

    public function getCustomisations(): array
    {
        return array_merge($this->wrapped->getCustomisations(), [
            ['type' => 'allergen_flag', 'name' => $this->allergenNote, 'price' => 0],
        ]);
    }
}
