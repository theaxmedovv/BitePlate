<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Base MenuItem — Abstraction via consistent interface.
 * Polymorphism: getTypeBadge() returns different colours per type
 * without the caller needing to know which type it is.
 */
class MenuItem extends Model
{
    protected $fillable = ['name', 'type', 'base_price', 'description', 'allergens', 'combo_items', 'is_available'];

    protected $casts = [
        'allergens'   => 'array',
        'combo_items' => 'array',
        'base_price'  => 'float',
        'is_available'=> 'boolean',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Polymorphism example: same call, different result per subtype */
    public function getTypeBadgeAttribute(): string
    {
        return match ($this->type) {
            'starter'  => 'bg-blue-100 text-blue-700',
            'main'     => 'bg-purple-100 text-purple-700',
            'dessert'  => 'bg-pink-100 text-pink-700',
            'beverage' => 'bg-cyan-100 text-cyan-700',
            'combo'    => 'bg-amber-100 text-amber-700',
            default    => 'bg-gray-100 text-gray-700',
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'starter'  => '🥗',
            'main'     => '🍽️',
            'dessert'  => '🍰',
            'beverage' => '🥤',
            'combo'    => '🎁',
            default    => '🍴',
        };
    }

    public function hasAllergen(string $allergen): bool
    {
        return in_array(strtolower($allergen), array_map('strtolower', $this->allergens ?? []), true);
    }
}
