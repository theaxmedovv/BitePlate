<?php

namespace App\Patterns\Command;

use App\Models\Order;
use App\Models\KitchenCommand;

/**
 * ConcreteCommand — raises an order's priority to the top of the kitchen queue.
 */
class ExpediteOrderCommand implements CommandInterface
{
    private int $previousPriority;

    public function __construct(
        private readonly Order $order,
        private readonly KitchenCommand $record
    ) {}

    public function execute(): void
    {
        $this->previousPriority = $this->record->priority;

        $this->record->update([
            'priority' => 1,
            'status'   => 'executed',
            'snapshot' => json_encode(['previous_priority' => $this->previousPriority]),
        ]);
    }

    public function undo(): void
    {
        $snapshot = json_decode($this->record->snapshot, true);
        $this->record->update([
            'priority' => $snapshot['previous_priority'] ?? 5,
            'status'   => 'undone',
        ]);
    }

    public function getDescription(): string
    {
        return "Expedite Order #{$this->order->id} — moved to top of queue";
    }
}
