<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'table_id', 'staff_id', 'status', 'pricing_strategy',
        'subtotal', 'discount', 'tax', 'total',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount' => 'float',
        'tax'      => 'float',
        'total'    => 'float',
    ];

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function kitchenCommands(): HasMany
    {
        return $this->hasMany(KitchenCommand::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'           => 'bg-gray-100 text-gray-700',
            'sent_to_kitchen'   => 'bg-blue-100 text-blue-700',
            'preparing'         => 'bg-yellow-100 text-yellow-700',
            'ready'             => 'bg-green-100 text-green-700',
            'served'            => 'bg-teal-100 text-teal-700',
            'billed'            => 'bg-purple-100 text-purple-700',
            'cancelled'         => 'bg-red-100 text-red-700',
            default             => 'bg-gray-100 text-gray-700',
        };
    }

    /** Aggregation: an Order aggregates OrderItems */
    public function calculateRawSubtotal(): float
    {
        return $this->orderItems->sum(fn($item) => $item->unit_price * $item->quantity);
    }
}
