<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function create(RestaurantTable $table)
    {
        $menuItems = MenuItem::where('is_available', true)->orderBy('type')->get();
        $staff     = Staff::orderBy('name')->get();
        $order     = $table->activeOrder();

        return view('orders.create', compact('table', 'menuItems', 'staff', 'order'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id'   => 'required|exists:restaurant_tables,id',
            'staff_id'   => 'required|exists:staff,id',
            'items'      => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity'     => 'required|integer|min:1|max:20',
        ]);

        $table = RestaurantTable::findOrFail($request->table_id);
        $staff = Staff::findOrFail($request->staff_id);

        $order = $this->orderService->createOrder($table, $staff);

        foreach ($request->items as $itemData) {
            $menuItem = MenuItem::findOrFail($itemData['menu_item_id']);
            $customisations = [];

            if (!empty($itemData['topping_name'])) {
                $customisations[] = [
                    'type'  => 'topping',
                    'name'  => $itemData['topping_name'],
                    'price' => (float)($itemData['topping_price'] ?? 0),
                ];
            }

            if (!empty($itemData['allergen_note'])) {
                $customisations[] = [
                    'type' => 'allergen_flag',
                    'name' => $itemData['allergen_note'],
                ];
            }

            if (!empty($itemData['special_prep'])) {
                $customisations[] = [
                    'type' => 'special_prep',
                    'name' => $itemData['special_prep'],
                ];
            }

            $this->orderService->addItem($order, $menuItem, (int)$itemData['quantity'], $customisations);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Order #{$order->id} created for Table {$table->number}.");
    }

    public function show(Order $order)
    {
        $order->load('orderItems.menuItem', 'table', 'staff');
        return view('orders.show', compact('order'));
    }

    public function sendToKitchen(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'This order has already been sent to the kitchen.');
        }

        $this->orderService->sendToKitchen($order);

        return redirect()->route('kitchen.index')
            ->with('success', "Order #{$order->id} sent to kitchen.");
    }

    public function markReady(Order $order)
    {
        $this->orderService->markReady($order);
        return back()->with('success', "Order #{$order->id} marked as ready.");
    }
}
