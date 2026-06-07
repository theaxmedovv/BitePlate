<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Patterns\Strategy\DineInStrategy;
use App\Patterns\Strategy\TakeAwayStrategy;
use App\Patterns\Strategy\DeliveryStrategy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrategyPatternTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Dine-in strategy includes 15% service charge and 8% tax
     */
    public function test_dine_in_strategy_calculates_with_service_charge()
    {
        $strategy = new DineInStrategy();
        $subtotal = 100.00;

        $serviceCharge = $strategy->getServiceCharge($subtotal);
        $this->assertEquals(15.00, $serviceCharge);

        $tax = $strategy->getTax($subtotal + $serviceCharge);
        $this->assertEquals(9.20, round($tax, 2));

        $total = $strategy->calculate($this->createMockOrder($subtotal));
        $this->assertEquals(124.20, round($total, 2));
    }

    /**
     * Test: Takeaway strategy has no service charge but has tax
     */
    public function test_takeaway_strategy_has_no_service_charge()
    {
        $strategy = new TakeAwayStrategy();
        $subtotal = 100.00;

        $serviceCharge = $strategy->getServiceCharge($subtotal);
        $this->assertEquals(0.0, $serviceCharge);

        $tax = $strategy->getTax($subtotal);
        $this->assertEquals(8.00, $tax);

        $total = $strategy->calculate($this->createMockOrder($subtotal));
        $this->assertEquals(108.00, round($total, 2));
    }

    /**
     * Test: Delivery strategy includes $5 delivery fee
     */
    public function test_delivery_strategy_includes_delivery_fee()
    {
        $strategy = new DeliveryStrategy();
        $subtotal = 100.00;

        $serviceCharge = $strategy->getServiceCharge($subtotal);
        $this->assertEquals(10.00, $serviceCharge); // 10% for delivery

        $total = $strategy->calculate($this->createMockOrder($subtotal));
        
        // 100 + 10 (service) + 5 (delivery fee) + 9.28 (tax) = 124.28
        $this->assertGreaterThan(124, $total);
    }

    /**
     * Test: Different strategies yield different totals for same order
     */
    public function test_different_strategies_produce_different_totals()
    {
        $order = $this->createMockOrder(100.00);

        $dineIn = new DineInStrategy();
        $takeaway = new TakeAwayStrategy();
        $delivery = new DeliveryStrategy();

        $totalDineIn = $dineIn->calculate($order);
        $totalTakeaway = $takeaway->calculate($order);
        $totalDelivery = $delivery->calculate($order);

        // All should be different
        $this->assertNotEquals($totalDineIn, $totalTakeaway);
        $this->assertNotEquals($totalTakeaway, $totalDelivery);
        $this->assertNotEquals($totalDineIn, $totalDelivery);

        // Delivery should be most expensive
        $this->assertGreaterThan($totalDineIn, $totalDelivery);
        $this->assertGreaterThan($totalTakeaway, $totalDelivery);
    }

    /**
     * Helper: Create mock order with subtotal
     */
    private function createMockOrder($subtotal)
    {
        $order = $this->createMock(Order::class);
        $order->method('getSubtotal')->willReturn($subtotal);
        return $order;
    }
}
