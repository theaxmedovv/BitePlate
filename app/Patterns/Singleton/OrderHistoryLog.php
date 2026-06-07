<?php

namespace App\Patterns\Singleton;

use App\Models\Order;
use App\Models\OrderHistoryLog as LogRecord;
use Illuminate\Support\Collection;

/**
 * Singleton Pattern — OrderHistoryLog
 *
 * Guarantees exactly one globally accessible audit log across all
 * subsystems.  PHP's static property stores the single instance;
 * the private constructor prevents external instantiation.
 *
 * Trade-off: a pure in-process singleton cannot be shared across
 * multiple web workers/processes.  In a multi-server deployment the
 * persistence layer (the `order_history_logs` DB table) acts as the
 * true single source of truth, and this class is the single facade
 * over it within one request lifecycle.
 */
final class OrderHistoryLog
{
    private static ?self $instance = null;

    private function __construct() {}

    // Prevent cloning and unserialization
    private function __clone() {}

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Append a confirmed order to the immutable audit log.
     */
    public function append(Order $order): LogRecord
    {
        $itemsSummary = $order->orderItems->map(fn($oi) => [
            'name'     => $oi->menuItem->name,
            'qty'      => $oi->quantity,
            'price'    => $oi->unit_price,
        ])->values()->toArray();

        return LogRecord::create([
            'order_id'        => $order->id,
            'table_number'    => $order->table->number,
            'staff_name'      => $order->staff->name,
            'items_summary'   => $itemsSummary,
            'pricing_strategy'=> $order->pricing_strategy,
            'subtotal'        => $order->subtotal,
            'discount'        => $order->discount,
            'tax'             => $order->tax,
            'total'           => $order->total,
        ]);
    }

    /**
     * All log entries within a date range (inclusive).
     */
    public function getByDateRange(string $from, string $to): Collection
    {
        return LogRecord::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->orderBy('created_at')
            ->get();
    }

    /**
     * All entries for a specific table number.
     */
    public function getByTable(int $tableNumber): Collection
    {
        return LogRecord::where('table_number', $tableNumber)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * The single most-ordered dish name across the entire log.
     */
    public function getMostOrderedItem(): ?string
    {
        $tally = [];

        foreach (LogRecord::all() as $record) {
            $items = json_decode($record->items_summary, true) ?? [];
            foreach ($items as $item) {
                $name = $item['name'];
                $tally[$name] = ($tally[$name] ?? 0) + $item['qty'];
            }
        }

        if (empty($tally)) {
            return null;
        }

        arsort($tally);
        return array_key_first($tally);
    }

    /**
     * Total revenue across all logged orders.
     */
    public function getTotalRevenue(): float
    {
        return (float) LogRecord::sum('total');
    }

    /**
     * Iterator-friendly: returns all records as a Collection.
     */
    public function all(): Collection
    {
        return LogRecord::orderBy('created_at', 'desc')->get();
    }
}
