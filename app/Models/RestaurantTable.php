<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Patterns\State\TableStateInterface;
use App\Patterns\State\TableStateResolver;

/**
 * Encapsulation: sensitive state data (who is sitting, current status)
 * is hidden behind getters and the State pattern — controllers never
 * manipulate the 'state' string directly.
 */
class RestaurantTable extends Model
{
    protected $table = 'restaurant_tables';

    protected $fillable = ['number', 'capacity', 'state', 'customer_name'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    public function activeOrder(): ?Order
    {
        return $this->orders()
            ->whereNotIn('status', ['billed', 'cancelled'])
            ->latest()
            ->first();
    }

    /** Polymorphism: returns the correct state object for the current state string. */
    public function getStateObject(): TableStateInterface
    {
        return TableStateResolver::resolve($this->state);
    }

    public function getStateLabelAttribute(): string
    {
        return $this->getStateObject()->getLabel();
    }

    public function getStateBadgeAttribute(): string
    {
        return $this->getStateObject()->getBadgeColour();
    }
}
