<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Inheritance: Manager, HeadChef, Waiter, Cashier all share this base.
 * Permission logic uses the role string to gate actions — a lightweight
 * alternative to full RBAC for this prototype.
 */
class Staff extends Model
{
    protected $fillable = ['name', 'role', 'email', 'pin'];

    protected $hidden = ['pin'];

    // Role-based permission map (Abstraction through data structure)
    private const PERMISSIONS = [
        'manager'   => ['view_tables', 'seat_customer', 'place_order', 'send_kitchen',
                        'view_kitchen', 'execute_kitchen', 'undo_kitchen',
                        'view_billing', 'generate_bill', 'view_reports', 'view_menu'],
        'head_chef' => ['view_kitchen', 'execute_kitchen', 'undo_kitchen', 'view_menu'],
        'waiter'    => ['view_tables', 'seat_customer', 'place_order', 'send_kitchen',
                        'view_kitchen', 'view_billing', 'view_menu'],
        'cashier'   => ['view_tables', 'view_billing', 'generate_bill', 'view_reports'],
    ];

    public function can(string $permission): bool
    {
        return in_array($permission, self::PERMISSIONS[$this->role] ?? [], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'manager'   => 'Manager',
            'head_chef' => 'Head Chef',
            'waiter'    => 'Waiter',
            'cashier'   => 'Cashier',
            default     => ucfirst($this->role),
        };
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
