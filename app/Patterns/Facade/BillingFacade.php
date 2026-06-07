<?php

namespace App\Patterns\Facade;

use App\Models\Order;
use App\Patterns\Singleton\OrderHistoryLog;
use App\Patterns\Strategy\PricingStrategyFactory;
use App\Patterns\Observer\OrderSubject;
use App\Patterns\Observer\WaiterNotifier;
use App\Patterns\Observer\ManagerDashboard;

/**
 * Facade Pattern — BillingFacade
 *
 * Exposes a single, simple interface over the complex subsystems of:
 *  - Pricing strategy selection and calculation
 *  - Tax computation
 *  - Tip handling
 *  - Bill splitting
 *  - Order history logging
 *  - Observer notification dispatch
 *
 * Controllers call only this class — they never touch pricing or logging directly.
 */
class BillingFacade
{
    /**
     * Generate a full bill for an order using the named pricing strategy.
     * Persists totals to the Order, writes to the audit log, and fires observer events.
     *
     * @return array{subtotal: float, discount: float, tax: float, total: float, strategy_label: string}
     */
    public function generateBill(Order $order, string $strategyName = 'standard'): array
    {
        $strategy = PricingStrategyFactory::make($strategyName);
        $totals   = $strategy->calculate($order);

        $order->update([
            'pricing_strategy' => $strategyName,
            'subtotal'         => $totals['subtotal'],
            'discount'         => $totals['discount'],
            'tax'              => $totals['tax'],
            'total'            => $totals['total'],
            'status'           => 'billed',
        ]);

        // Transition the table to awaiting-bill state
        $order->table->getStateObject()->requestBill($order->table);

        // Singleton audit log
        OrderHistoryLog::getInstance()->append($order->fresh(['table', 'staff', 'orderItems.menuItem']));

        // Observer notifications
        $subject = new OrderSubject();
        $subject->attach(new WaiterNotifier());
        $subject->attach(new ManagerDashboard());
        $subject->notifyObservers('order_billed', [
            'order_id' => $order->id,
            'table'    => $order->table->number,
            'total'    => number_format($totals['total'], 2),
        ]);

        return array_merge($totals, ['strategy_label' => $strategy->getDescription()]);
    }

    /**
     * Split a bill total evenly among a number of guests.
     *
     * @return float[] Amount each guest owes
     */
    public function splitBill(float $total, int $guests): array
    {
        if ($guests < 1) {
            throw new \InvalidArgumentException('Number of guests must be at least 1.');
        }

        $perHead   = round($total / $guests, 2);
        $remainder = round($total - ($perHead * $guests), 2);

        $shares = array_fill(0, $guests, $perHead);
        $shares[0] += $remainder; // absorb rounding on first share

        return $shares;
    }

    /**
     * Calculate tip amount from a percentage of the total.
     */
    public function calculateTip(float $total, float $tipPercent): float
    {
        return round($total * ($tipPercent / 100), 2);
    }
}
