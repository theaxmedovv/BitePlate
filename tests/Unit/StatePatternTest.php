<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\Staff;
use App\Patterns\State\PendingState;
use App\Patterns\State\CookingState;
use App\Patterns\State\ReadyState;
use App\Patterns\State\ServedState;
use App\Patterns\State\CancelledState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatePatternTest extends TestCase
{
    use RefreshDatabase;

    protected Order $order;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::create([
            'table_id'  => 1,
            'staff_id'  => 1,
            'status'    => 'pending',
        ]);
    }

    /**
     * Test: Order starts in pending state
     */
    public function test_order_starts_in_pending_state()
    {
        $this->order->updateState(new PendingState());
        $this->assertEquals('pending', $this->order->getStateName());
    }

    /**
     * Test: Pending state can transition to cooking
     */
    public function test_pending_state_transitions_to_cooking()
    {
        $state = new PendingState();
        $state->send($this->order);

        $this->assertEquals('cooking', $this->order->status);
    }

    /**
     * Test: Cooking state cannot go back to pending
     */
    public function test_cooking_state_cannot_send_again()
    {
        $this->order->update(['status' => 'cooking']);
        $state = new CookingState();

        $this->expectException(\Exception::class);
        $state->send($this->order);
    }

    /**
     * Test: Cooking state can complete to ready
     */
    public function test_cooking_state_completes_to_ready()
    {
        $this->order->update(['status' => 'cooking']);
        $state = new CookingState();
        $state->complete($this->order);

        $this->assertEquals('ready', $this->order->status);
    }

    /**
     * Test: Ready state can serve order
     */
    public function test_ready_state_can_serve()
    {
        $this->order->update(['status' => 'ready']);
        $state = new ReadyState();
        $state->serve($this->order);

        $this->assertEquals('served', $this->order->status);
    }

    /**
     * Test: Cannot serve order still cooking
     */
    public function test_cannot_serve_order_still_cooking()
    {
        $this->order->update(['status' => 'cooking']);
        $state = new CookingState();

        $this->expectException(\Exception::class);
        $state->serve($this->order);
    }

    /**
     * Test: Pending order can be cancelled
     */
    public function test_pending_order_can_be_cancelled()
    {
        $state = new PendingState();
        $state->cancel($this->order);

        $this->assertEquals('cancelled', $this->order->status);
    }

    /**
     * Test: Cooking order can be cancelled
     */
    public function test_cooking_order_can_be_cancelled()
    {
        $this->order->update(['status' => 'cooking']);
        $state = new CookingState();
        $state->cancel($this->order);

        $this->assertEquals('cancelled', $this->order->status);
    }

    /**
     * Test: Cannot cancel ready order
     */
    public function test_cannot_cancel_ready_order()
    {
        $this->order->update(['status' => 'ready']);
        $state = new ReadyState();

        $this->expectException(\Exception::class);
        $state->cancel($this->order);
    }

    /**
     * Test: Full order lifecycle
     */
    public function test_full_order_lifecycle()
    {
        // Pending → Cooking
        $pending = new PendingState();
        $pending->send($this->order);
        $this->assertEquals('cooking', $this->order->status);

        // Cooking → Ready
        $cooking = new CookingState();
        $cooking->complete($this->order);
        $this->assertEquals('ready', $this->order->status);

        // Ready → Served
        $ready = new ReadyState();
        $ready->serve($this->order);
        $this->assertEquals('served', $this->order->status);
    }
}
