<?php

namespace App\Patterns\Composite;

/**
 * Composite Pattern — Composite node representing a set meal / combo deal.
 *
 * Pricing logic: the combo price is either a fixed override or the
 * sum of children minus a combo discount percentage.  Either way,
 * callers use getPrice() identically to a single DishLeaf.
 */
class ComboMealComposite implements MenuComponent
{
    /** @var MenuComponent[] */
    private array $children = [];

    public function __construct(
        private readonly string $name,
        private readonly ?float $fixedPrice   = null,
        private readonly float  $discountRate = 0.10
    ) {}

    public function add(MenuComponent $component): void
    {
        $this->children[] = $component;
    }

    public function remove(MenuComponent $component): void
    {
        $this->children = array_filter(
            $this->children,
            fn($c) => $c !== $component
        );
    }

    public function getPrice(): float
    {
        if ($this->fixedPrice !== null) {
            return $this->fixedPrice;
        }

        $sum = array_sum(array_map(fn($c) => $c->getPrice(), $this->children));
        return round($sum * (1 - $this->discountRate), 2);
    }

    public function display(int $depth = 0): string
    {
        $indent = str_repeat('  ', $depth);
        $lines  = ["{$indent}[COMBO] {$this->name}: £" . number_format($this->getPrice(), 2)];

        foreach ($this->children as $child) {
            $lines[] = $child->display($depth + 1);
        }

        return implode("\n", $lines);
    }

    public function isComposite(): bool { return true; }
}
