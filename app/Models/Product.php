<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'bar_id',
        'name',
        'category',
        'price',
        'cost_price',
        'quantity',
        'status',
        'image',
        'popularity',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Helper attribute: total sold could be computed via relations
    public function getTotalSoldAttribute()
    {
        return $this->orderItems()->sum('quantity');
    }
}
