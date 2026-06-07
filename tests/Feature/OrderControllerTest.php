<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected RestaurantTable $table;
    protected Staff $staff;
    protected MenuItem $menuItem;

    public function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->table = RestaurantTable::create([
            'number'     => 5,
            'capacity'   => 4,
            'is_available' => true,
        ]);

        $this->staff = Staff::create([
            'name'     => 'John Waiter',
            'role'     => 'waiter',
            'email'    => 'john@example.com',
            'pin'      => '1234',
            'is_active' => true,
        ]);

        $this->menuItem = MenuItem::create([
            'name'             => 'Grilled Salmon',
            'type'             => 'main',
            'category'         => 'entrees',
            'price'            => 24.99,
            'is_available'     => true,
            'preparation_time' => 30,
        ]);
    }

    /**
     * Test: View order creation form
     */
    public function test_user_can_view_create_order_form()
    {
        $response = $this->get("/orders/create/{$this->table->id}");

        $response->assertStatus(200);
        $response->assertViewIs('orders.create');
        $response->assertViewHas('table', $this->table);
        $response->assertViewHas('menuItems');
    }

    /**
     * Test: Create order with valid data
     */
    public function test_user_can_create_order_with_items()
    {
        $response = $this->post('/orders', [
            'table_id' => $this->table->id,
            'staff_id' => $this->staff->id,
            'items'    => [
                [
                    'menu_item_id' => $this->menuItem->id,
                    'quantity'     => 2,
                    'topping_name' => '',
                    'topping_price' => 0,
                    'allergen_note' => '',
                    'special_prep'  => 'No salt',
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'table_id' => $this->table->id,
            'staff_id' => $this->staff->id,
        ]);

        $order = Order::first();
        $this->assertCount(1, $order->orderItems);
    }

    /**
     * Test: Order requires items
     */
    public function test_order_creation_requires_items()
    {
        $response = $this->post('/orders', [
            'table_id' => $this->table->id,
            'staff_id' => $this->staff->id,
            'items'    => [],
        ]);

        $response->assertSessionHasErrors('items');
    }

    /**
     * Test: Order item quantity must be at least 1
     */
    public function test_order_item_quantity_must_be_at_least_one()
    {
        $response = $this->post('/orders', [
            'table_id' => $this->table->id,
            'staff_id' => $this->staff->id,
            'items'    => [
                [
                    'menu_item_id' => $this->menuItem->id,
                    'quantity'     => 0,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
    }

    /**
     * Test: View order details
     */
    public function test_user_can_view_order_details()
    {
        $order = Order::create([
            'table_id'  => $this->table->id,
            'staff_id'  => $this->staff->id,
            'status'    => 'pending',
        ]);

        OrderItem::create([
            'order_id'    => $order->id,
            'menu_item_id' => $this->menuItem->id,
            'quantity'    => 2,
            'price'       => $this->menuItem->price,
        ]);

        $response = $this->get("/orders/{$order->id}");

        $response->assertStatus(200);
        $response->assertViewIs('orders.show');
        $response->assertViewHas('order', $order);
    }

    /**
     * Test: Send order to kitchen changes status
     */
    public function test_user_can_send_order_to_kitchen()
    {
        $order = Order::create([
            'table_id'  => $this->table->id,
            'staff_id'  => $this->staff->id,
            'status'    => 'pending',
        ]);

        OrderItem::create([
            'order_id'    => $order->id,
            'menu_item_id' => $this->menuItem->id,
            'quantity'    => 1,
            'price'       => $this->menuItem->price,
        ]);

        $response = $this->post("/orders/{$order->id}/send-to-kitchen");

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'cooking',
        ]);
    }

    /**
     * Test: Cannot send already sent order to kitchen
     */
    public function test_cannot_send_already_sent_order_to_kitchen()
    {
        $order = Order::create([
            'table_id'  => $this->table->id,
            'staff_id'  => $this->staff->id,
            'status'    => 'cooking',
        ]);

        $response = $this->post("/orders/{$order->id}/send-to-kitchen");

        $response->assertSessionHasErrors();
    }

    /**
     * Test: Mark order as ready
     */
    public function test_user_can_mark_order_ready()
    {
        $order = Order::create([
            'table_id'  => $this->table->id,
            'staff_id'  => $this->staff->id,
            'status'    => 'cooking',
        ]);

        $response = $this->post("/orders/{$order->id}/mark-ready");

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'ready',
        ]);
    }

    /**
     * Test: Order customisations are saved
     */
    public function test_order_customisations_are_saved()
    {
        $response = $this->post('/orders', [
            'table_id' => $this->table->id,
            'staff_id' => $this->staff->id,
            'items'    => [
                [
                    'menu_item_id' => $this->menuItem->id,
                    'quantity'     => 1,
                    'topping_name' => 'Extra Sauce',
                    'topping_price' => 1.50,
                    'allergen_note' => 'Contains nuts',
                    'special_prep'  => 'Medium rare',
                ],
            ],
        ]);

        $order = Order::first();
        $orderItem = $order->orderItems->first();

        $this->assertNotNull($orderItem->customisations);
        $customisations = json_decode($orderItem->customisations, true);
        
        $this->assertCount(3, $customisations);
        $this->assertEquals('topping', $customisations[0]['type']);
        $this->assertEquals('Extra Sauce', $customisations[0]['name']);
    }
}
