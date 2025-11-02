<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'bar_id',
        'name',
        'description',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
