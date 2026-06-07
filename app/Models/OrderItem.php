<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Composition: an OrderItem cannot exist independently of an Order.
 * If the Order is deleted, all its OrderItems are deleted via cascade.
 */
class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_item_id', 'quantity', 'unit_price', 'customisations'];

    protected $casts = [
        'customisations' => 'array',
        'unit_price'     => 'float',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function getLineTotalAttribute(): float
    {
        return $this->unit_price * $this->quantity;
    }

    public function hasAllergenFlag(): bool
    {
        foreach ($this->customisations ?? [] as $c) {
            if ($c['type'] === 'allergen_flag') {
                return true;
            }
        }
        return false;
    }

    public function getAllergenFlagNote(): string
    {
        foreach ($this->customisations ?? [] as $c) {
            if ($c['type'] === 'allergen_flag') {
                return $c['name'];
            }
        }
        return '';
    }
}
