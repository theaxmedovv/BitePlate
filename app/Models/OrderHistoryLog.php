<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Persistence record for the Singleton OrderHistoryLog.
 * Immutable once created — no fillable update methods exposed.
 */
class OrderHistoryLog extends Model
{
    protected $fillable = [
        'order_id', 'table_number', 'staff_name', 'items_summary',
        'pricing_strategy', 'subtotal', 'discount', 'tax', 'total',
    ];

    protected $casts = [
        'items_summary' => 'array',
        'subtotal'      => 'float',
        'discount'      => 'float',
        'tax'           => 'float',
        'total'         => 'float',
    ];
}
