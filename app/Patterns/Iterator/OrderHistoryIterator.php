<?php

namespace App\Patterns\Iterator;

use App\Models\OrderHistoryLog;
use Illuminate\Support\Collection;

/**
 * Iterator Pattern — OrderHistoryIterator
 *
 * Provides a uniform traversal interface over the order history log
 * regardless of how records are stored internally.  If the storage
 * format ever changes (e.g. from SQLite to Redis), only this class
 * needs updating — reporting code is unaffected.
 */
class OrderHistoryIterator implements \Iterator
{
    private int $position = 0;

    /** @var OrderHistoryLog[] */
    private array $records;

    public function __construct(Collection $records)
    {
        $this->records = $records->values()->all();
    }

    public function current(): OrderHistoryLog
    {
        return $this->records[$this->position];
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return isset($this->records[$this->position]);
    }

    // ---- Reporting helpers that traverse via the iterator ----

    /** @return array<string, float> category => total revenue */
    public function revenueByCategory(): array
    {
        $this->rewind();
        $totals = [];

        while ($this->valid()) {
            $record = $this->current();
            $items  = json_decode($record->items_summary, true) ?? [];

            foreach ($items as $item) {
                $cat = $item['type'] ?? 'other';
                $totals[$cat] = ($totals[$cat] ?? 0) + ($item['price'] * $item['qty']);
            }

            $this->next();
        }

        return $totals;
    }

    /** @return array<string, int> dish name => order count, top N */
    public function topDishes(int $n = 10): array
    {
        $this->rewind();
        $tally = [];

        while ($this->valid()) {
            $record = $this->current();
            $items  = json_decode($record->items_summary, true) ?? [];

            foreach ($items as $item) {
                $tally[$item['name']] = ($tally[$item['name']] ?? 0) + $item['qty'];
            }

            $this->next();
        }

        arsort($tally);
        return array_slice($tally, 0, $n, true);
    }
}
