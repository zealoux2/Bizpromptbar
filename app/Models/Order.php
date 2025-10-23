<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'bar_id',
        'staff_id',
        'order_number',
        'type',
        'total_amount',
        'amount_remitted',
        'profit',
        'loss',
        'status',
        'payment_status',
        'payment_method',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
