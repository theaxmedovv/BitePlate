<?php

namespace App\Patterns\Command;

use App\Models\Order;
use App\Models\KitchenCommand;

/**
 * ConcreteCommand — tells the kitchen to start preparing an order.
 * Stores a snapshot of the previous status so undo() can restore it.
 */
class PrepareOrderCommand implements CommandInterface
{
    private string $previousStatus;

    public function __construct(
        private readonly Order $order,
        private readonly KitchenCommand $record
    ) {}

    public function execute(): void
    {
        $this->previousStatus = $this->order->status;

        $this->order->update(['status' => 'preparing']);
        $this->record->update([
            'status'   => 'executed',
            'snapshot' => json_encode(['previous_status' => $this->previousStatus]),
        ]);
    }

    public function undo(): void
    {
        $snapshot = json_decode($this->record->snapshot, true);
        $this->order->update(['status' => $snapshot['previous_status'] ?? 'sent_to_kitchen']);
        $this->record->update(['status' => 'undone']);
    }

    public function getDescription(): string
    {
        return "Prepare Order #{$this->order->id} (Table {$this->order->table->number})";
    }
}
