<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Patterns\Command\KitchenQueue;
use App\Patterns\Observer\OrderSubject;
use App\Patterns\Observer\WaiterNotifier;
use App\Patterns\Observer\ManagerDashboard;
use App\Patterns\Observer\KitchenDisplay;
use App\Patterns\Decorator\ConcreteMenuItem;
use App\Patterns\Decorator\AllergenFlagDecorator;
use App\Patterns\Decorator\ExtraToppingDecorator;
use App\Patterns\Decorator\SpecialPrepDecorator;
use Illuminate\Support\Collection;

/**
 * OrderService orchestrates: Decorator (customisation), Observer (events),
 * and Command (kitchen dispatch) in a single coherent flow.
 */
class OrderService
{
    public function __construct(private readonly KitchenQueue $kitchenQueue) {}

    /**
     * Create a new order for a table and seat the customer.
     */
    public function createOrder(RestaurantTable $table, Staff $staff): Order
    {
        return Order::create([
            'table_id' => $table->id,
            'staff_id' => $staff->id,
            'status'   => 'pending',
        ]);
    }

    /**
     * Add an item to an order, applying Decorator customisations,
     * then persisting the decorated price and customisation list.
     *
     * @param array<array{type:string,name:string,price:float}> $customisations
     */
    public function addItem(Order $order, MenuItem $menuItem, int $qty, array $customisations = []): OrderItem
    {
        // Decorator pattern — layer customisations onto the base item
        $component = new ConcreteMenuItem($menuItem);

        foreach ($customisations as $c) {
            $component = match ($c['type']) {
                'topping'      => new ExtraToppingDecorator($component, $c['name'], (float)($c['price'] ?? 0)),
                'allergen_flag'=> new AllergenFlagDecorator($component, $c['name']),
                'special_prep' => new SpecialPrepDecorator($component, $c['name']),
                default        => $component,
            };
        }

        $item = OrderItem::create([
            'order_id'       => $order->id,
            'menu_item_id'   => $menuItem->id,
            'quantity'       => $qty,
            'unit_price'     => $component->getPrice(),
            'customisations' => $component->getCustomisations(),
        ]);

        return $item;
    }

    /**
     * Send an order to the kitchen:
     *  1. Transition order status (State logic via Command)
     *  2. Fire Observer events (kitchen display, allergy alerts)
     *  3. Create PrepareOrderCommand in the kitchen queue
     */
    public function sendToKitchen(Order $order): void
    {
        $order->update(['status' => 'sent_to_kitchen']);

        $subject = new OrderSubject();
        $subject->attach(new KitchenDisplay());
        $subject->attach(new ManagerDashboard());
        $subject->attach(new WaiterNotifier());

        $allergenItems = $order->orderItems->filter(fn($oi) => $oi->hasAllergenFlag());

        $subject->notifyObservers('order_sent_to_kitchen', [
            'order_id' => $order->id,
            'table'    => $order->table->number,
            'items'    => $order->orderItems->count(),
        ]);

        // Fire an allergy alert for each flagged item (Observer)
        foreach ($allergenItems as $oi) {
            $subject->notifyObservers('allergy_alert', [
                'order_id' => $order->id,
                'table'    => $order->table->number,
                'allergens'=> $oi->getAllergenFlagNote(),
            ]);
        }

        // Command pattern — queue the prepare action
        $this->kitchenQueue->dispatch('prepare', $order);
    }

    /**
     * Mark an order as served and notify the waiter.
     */
    public function markReady(Order $order): void
    {
        $order->update(['status' => 'ready']);

        $subject = new OrderSubject();
        $subject->attach(new WaiterNotifier());
        $subject->notifyObservers('order_ready', [
            'order_id' => $order->id,
            'table'    => $order->table->number,
        ]);
    }
}
