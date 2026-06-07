<?php

namespace Tests\Unit;

use App\Models\MenuItem;
use App\Patterns\Decorator\ExtraCheeseDecorator;
use App\Patterns\Decorator\SpicyDecorator;
use App\Patterns\Decorator\NoIceDecorator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DecoratorPatternTest extends TestCase
{
    use RefreshDatabase;

    protected MenuItem $burger;

    public function setUp(): void
    {
        parent::setUp();

        $this->burger = MenuItem::create([
            'name'             => 'Classic Burger',
            'type'             => 'main',
            'price'            => 12.99,
            'is_available'     => true,
            'preparation_time' => 20,
        ]);
    }

    /**
     * Test: Extra cheese decorator adds price
     */
    public function test_extra_cheese_decorator_adds_price()
    {
        $decorated = new ExtraCheeseDecorator($this->burger);

        $this->assertEquals(14.49, $decorated->getPrice());
        $this->assertStringContainsString('Extra Cheese', $decorated->getName());
    }

    /**
     * Test: Spicy decorator adds price
     */
    public function test_spicy_decorator_adds_price()
    {
        $decorated = new SpicyDecorator($this->burger);

        $this->assertEquals(13.74, $decorated->getPrice());
        $this->assertStringContainsString('Spicy', $decorated->getName());
    }

    /**
     * Test: No ice decorator doesn't add price
     */
    public function test_no_ice_decorator_no_price_change()
    {
        $decorated = new NoIceDecorator($this->burger);

        $this->assertEquals(12.99, $decorated->getPrice());
        $this->assertStringContainsString('No Ice', $decorated->getName());
    }

    /**
     * Test: Decorators can be stacked
     */
    public function test_decorators_can_be_stacked()
    {
        $decorated = new NoIceDecorator(
            new SpicyDecorator(
                new ExtraCheeseDecorator($this->burger)
            )
        );

        // 12.99 + 1.50 + 0.75 + 0 = 15.24
        $this->assertEquals(15.24, $decorated->getPrice());

        $name = $decorated->getName();
        $this->assertStringContainsString('Extra Cheese', $name);
        $this->assertStringContainsString('Spicy', $name);
        $this->assertStringContainsString('No Ice', $name);
    }

    /**
     * Test: Decorator order doesn't affect price
     */
    public function test_decorator_order_doesnt_affect_price()
    {
        $stack1 = new NoIceDecorator(
            new SpicyDecorator(
                new ExtraCheeseDecorator($this->burger)
            )
        );

        $stack2 = new ExtraCheeseDecorator(
            new SpicyDecorator(
                new NoIceDecorator($this->burger)
            )
        );

        $this->assertEquals($stack1->getPrice(), $stack2->getPrice());
    }

    /**
     * Test: Decorator preserves base item description
     */
    public function test_decorator_uses_base_description()
    {
        $decorated = new ExtraCheeseDecorator($this->burger);

        $description = $decorated->getDescription();
        $this->assertStringContainsString('extra mozzarella', $description);
    }

    /**
     * Test: Multiple instances are independent
     */
    public function test_multiple_instances_are_independent()
    {
        $burger1 = new ExtraCheeseDecorator($this->burger);
        $burger2 = new SpicyDecorator($this->burger);

        $this->assertEquals(14.49, $burger1->getPrice());
        $this->assertEquals(13.74, $burger2->getPrice());
    }
}
