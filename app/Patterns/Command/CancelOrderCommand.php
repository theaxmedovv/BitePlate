<?php

namespace App\Patterns\Command;

use App\Models\Order;
use App\Models\KitchenCommand;

/**
 * ConcreteCommand — cancels an order that has not yet started preparation.
 */
class CancelOrderCommand implements CommandInterface
{
    private string $previousStatus;

    public function __construct(
        private readonly Order $order,
        private readonly KitchenCommand $record
    ) {}

    public function execute(): void
    {
        $this->previousStatus = $this->order->status;

        $this->order->update(['status' => 'cancelled']);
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
        return "Cancel Order #{$this->order->id} (Table {$this->order->table->number})";
    }
}
