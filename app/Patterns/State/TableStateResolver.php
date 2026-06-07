<?php

namespace App\Patterns\State;

class TableStateResolver
{
    public static function resolve(string $stateName): TableStateInterface
    {
        return match ($stateName) {
            'reserved'      => new ReservedState(),
            'occupied'      => new OccupiedState(),
            'awaiting_bill' => new AwaitingBillState(),
            'cleared'       => new ClearedState(),
            default         => new FreeState(),
        };
    }
}
