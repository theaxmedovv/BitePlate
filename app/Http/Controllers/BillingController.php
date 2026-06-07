<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Patterns\Facade\BillingFacade;
use App\Patterns\Strategy\PricingStrategyFactory;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __construct(private readonly BillingFacade $billing) {}

    public function show(Order $order)
    {
        $order->load('orderItems.menuItem', 'table', 'staff');
        $strategies = PricingStrategyFactory::all();

        return view('billing.show', compact('order', 'strategies'));
    }

    public function generate(Request $request, Order $order)
    {
        $request->validate([
            'pricing_strategy' => 'required|in:standard,happy_hour,loyalty_card,group_discount',
            'tip_percent'      => 'nullable|numeric|min:0|max:100',
            'split_guests'     => 'nullable|integer|min:1|max:20',
        ]);

        $order->load('orderItems.menuItem', 'table', 'staff');

        $totals    = $this->billing->generateBill($order, $request->pricing_strategy);
        $tip       = $request->tip_percent
            ? $this->billing->calculateTip($totals['total'], (float)$request->tip_percent)
            : 0;

        $splits = null;
        if ($request->split_guests && $request->split_guests > 1) {
            $splits = $this->billing->splitBill($totals['total'] + $tip, (int)$request->split_guests);
        }

        return view('billing.receipt', compact('order', 'totals', 'tip', 'splits'));
    }
}
