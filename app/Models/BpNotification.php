<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BpNotification extends Model
{
    protected $table = 'biteplate_notifications';

    protected $fillable = ['type', 'message', 'recipient_role', 'order_id', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];
}
