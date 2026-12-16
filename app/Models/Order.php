<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'menu_item',
        'quantity',
        'unit_price',
        'total_price',
        'status',
        'notes',
        'notification_message',
        'order_type',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
