<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Patterns\Facade\BillingFacade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingFacadeTest extends TestCase
{
    use RefreshDatabase;

    protected Order $order;
    protected MenuItem $item;

    public function setUp(): void
    {
        parent::setUp();

        $this->item = MenuItem::create([
            'name'             => 'Salmon',
            'type'             => 'main',
            'price'            => 24.99,
            'is_available'     => true,
            'preparation_time' => 30,
        ]);

        $this->order = Order::create([
            'table_id'      => 1,
            'staff_id'      => 1,
            'status'        => 'ready',
            'service_type'  => 'dine_in',
            'payment_method' => 'card',
            'customer_id'   => 1,
        ]);

        OrderItem::create([
            'order_id'     => $this->order->id,
            'menu_item_id' => $this->item->id,
            'quantity'     => 2,
            'price'        => $this->item->price,
        ]);
    }

    /**
     * Test: Facade generates bill for dine-in order
     */
    public function test_facade_generates_bill_for_dine_in()
    {
        $bill = BillingFacade::generateBill($this->order);

        $this->assertArrayHasKey('order_id', $bill);
        $this->assertArrayHasKey('subtotal', $bill);
        $this->assertArrayHasKey('service_charge', $bill);
        $this->assertArrayHasKey('tax', $bill);
        $this->assertArrayHasKey('total', $bill);

        // Subtotal: 24.99 * 2 = 49.98
        $this->assertEquals(49.98, $bill['subtotal']);

        // Service charge: 49.98 * 0.15 = 7.497
        $this->assertEquals(7.50, round($bill['service_charge'], 2));
    }

    /**
     * Test: Facade handles takeaway order
     */
    public function test_facade_handles_takeaway_order()
    {
        $this->order->update(['service_type' => 'takeaway']);

        $bill = BillingFacade::generateBill($this->order);

        // Takeaway should have no service charge
        $this->assertEquals(0, $bill['service_charge']);
    }

    /**
     * Test: Facade requires valid payment method
     */
    public function test_facade_requires_payment_method()
    {
        $this->order->update(['payment_method' => null]);

        $this->expectException(\Exception::class);
        BillingFacade::generateBill($this->order);
    }

    /**
     * Test: Facade requires order status to be ready
     */
    public function test_facade_requires_order_ready_status()
    {
        $this->order->update(['status' => 'pending']);

        $this->expectException(\Exception::class);
        BillingFacade::generateBill($this->order);
    }

    /**
     * Test: Facade requires order to have items
     */
    public function test_facade_requires_order_items()
    {
        $this->order->orderItems()->delete();

        $this->expectException(\Exception::class);
        BillingFacade::generateBill($this->order);
    }

    /**
     * Test: Facade includes strategy description
     */
    public function test_facade_includes_strategy_description()
    {
        $bill = BillingFacade::generateBill($this->order);

        $this->assertStringContainsString('Dine-In', $bill['strategy']);
        $this->assertStringContainsString('15%', $bill['strategy']);
    }

    /**
     * Test: Facade calculates correct total
     */
    public function test_facade_calculates_correct_total()
    {
        $bill = BillingFacade::generateBill($this->order);

        // Subtotal: 49.98
        // Service: 7.50
        // Tax on (49.98 + 7.50): 4.60
        // Total: ~62.08
        $this->assertGreaterThan(61, $bill['total']);
        $this->assertLessThan(63, $bill['total']);
    }

    /**
     * Test: Facade timestamps bill
     */
    public function test_facade_timestamps_bill()
    {
        $bill = BillingFacade::generateBill($this->order);

        $this->assertArrayHasKey('timestamp', $bill);
        $this->assertNotNull($bill['timestamp']);
    }
}
