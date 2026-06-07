<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KitchenCommand extends Model
{
    protected $fillable = ['order_id', 'command_type', 'status', 'priority', 'snapshot'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
