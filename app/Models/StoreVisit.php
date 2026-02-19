<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreVisit extends Model
{
    protected $fillable = ['bar_id','customer_id','table_id','staff_id','visit_token','ip_address','status','expires_at'];

    protected $casts = ['expires_at' => 'datetime'];

    public function bar(): BelongsTo { return $this->belongsTo(Bar::class); }

    public function table(): BelongsTo { return $this->belongsTo(TableQrCode::class,'table_id'); }

    public function staff(): BelongsTo { return $this->belongsTo(Staff::class); }

    public function cartItems(): HasMany { return $this->hasMany(VisitCartItem::class); }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

