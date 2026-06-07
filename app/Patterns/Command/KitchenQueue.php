<?php

namespace App\Patterns\Command;

use App\Models\KitchenCommand;
use App\Models\Order;
use Illuminate\Support\Collection;

/**
 * Invoker — the KitchenQueue holds and executes Command objects.
 *
 * It never knows what the commands do internally; it only calls
 * execute() and undo(), which makes it trivial to add new command
 * types without changing this class (Open/Closed Principle).
 */
class KitchenQueue
{
    /**
     * Build and immediately execute a command, persisting it to the DB.
     */
    public function dispatch(string $commandType, Order $order): CommandInterface
    {
        $record = KitchenCommand::create([
            'order_id'     => $order->id,
            'command_type' => $commandType,
            'status'       => 'pending',
            'priority'     => $commandType === 'expedite' ? 1 : 5,
        ]);

        $command = $this->resolve($commandType, $order, $record);
        $command->execute();

        return $command;
    }

    /**
     * Undo the most recently executed command for the given order.
     */
    public function undoLast(Order $order): ?CommandInterface
    {
        $record = KitchenCommand::where('order_id', $order->id)
            ->where('status', 'executed')
            ->latest()
            ->first();

        if (!$record) {
            return null;
        }

        $command = $this->resolve($record->command_type, $order, $record);
        $command->undo();

        return $command;
    }

    /**
     * Return all pending commands ordered by priority then creation time.
     */
    public function getPendingQueue(): Collection
    {
        return KitchenCommand::with('order.table')
            ->where('status', 'pending')
            ->orderBy('priority')
            ->orderBy('created_at')
            ->get();
    }

    private function resolve(string $type, Order $order, KitchenCommand $record): CommandInterface
    {
        return match ($type) {
            'prepare'  => new PrepareOrderCommand($order, $record),
            'cancel'   => new CancelOrderCommand($order, $record),
            'expedite' => new ExpediteOrderCommand($order, $record),
            default    => throw new \InvalidArgumentException("Unknown command type: {$type}"),
        };
    }
}
