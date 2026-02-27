<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Helper\GeneratesOrderNumber;

class Order extends Model
{
    use HasFactory;
    use GeneratesOrderNumber;

    protected $fillable = [
        'bar_id',
        'staff_id',
        'table_id',
        'order_number',
        'store_visit_id',
        'type',
        'total_amount',
        'amount_remitted',
        'profit',
        'loss',
        'status',
        'payment_status',
        'payment_method',
        'bonus_used',
        'service_fee_amount',
        'tax_amount',
        'customer_request',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function table()
    {
        return $this->belongsTo(TableQrCode::class, 'table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function storeVisit()
    {
        return $this->belongsTo(StoreVisit::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = $order->generateUniqueOrderNumber();
        });
    }
}
