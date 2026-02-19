<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitCartItem extends Model
{
    protected $fillable = ['store_visit_id','product_id','quantity','price_snapshot'];

    public function visit(): BelongsTo { return $this->belongsTo(StoreVisit::class,'store_visit_id'); }

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}