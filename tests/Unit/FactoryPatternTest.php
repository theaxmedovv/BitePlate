<?php

namespace Tests\Unit;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Patterns\Factory\MenuItemFactory;
use App\Patterns\Strategy\DineInStrategy;
use App\Patterns\Strategy\TakeAwayStrategy;
use App\Patterns\Strategy\DeliveryStrategy;
use App\Services\OrderService;
use PHPUnit\Framework\TestCase;
use Tests\TestCase as LaravelTestCase;

class FactoryPatternTest extends LaravelTestCase
{
    /**
     * Test: Factory creates starter with correct preparation time
     */
    public function test_factory_creates_starter_with_correct_prep_time()
    {
        $item = MenuItemFactory::create('starter', [
            'name'  => 'Bruschetta',
            'price' => 6.99,
        ]);

        $this->assertEquals('starter', $item->type);
        $this->assertEquals(15, $item->preparation_time);
        $this->assertEquals('appetizers', $item->category);
        $this->assertTrue($item->available);
    }

    /**
     * Test: Factory creates main dish with correct preparation time
     */
    public function test_factory_creates_main_with_correct_prep_time()
    {
        $item = MenuItemFactory::create('main', [
            'name'  => 'Grilled Salmon',
            'price' => 24.99,
        ]);

        $this->assertEquals('main', $item->type);
        $this->assertEquals(30, $item->preparation_time);
        $this->assertEquals('entrees', $item->category);
    }

    /**
     * Test: Factory creates beverage with short preparation time
     */
    public function test_factory_creates_beverage_with_short_prep_time()
    {
        $item = MenuItemFactory::create('beverage', [
            'name'  => 'Coffee',
            'price' => 2.99,
        ]);

        $this->assertEquals('beverage', $item->type);
        $this->assertEquals(5, $item->preparation_time);
    }

    /**
     * Test: Factory throws exception for unknown type
     */
    public function test_factory_throws_exception_for_unknown_type()
    {
        $this->expectException(\InvalidArgumentException::class);
        MenuItemFactory::create('unknown_type', ['name' => 'Test', 'price' => 10]);
    }

    /**
     * Test: Factory creates combo with highest preparation time
     */
    public function test_factory_creates_combo_with_highest_prep_time()
    {
        $item = MenuItemFactory::create('combo', [
            'name'  => 'Family Combo',
            'price' => 49.99,
        ]);

        $this->assertEquals('combo', $item->type);
        $this->assertEquals(40, $item->preparation_time);
    }
}
