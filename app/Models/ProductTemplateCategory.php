<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductTemplateCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function templates()
    {
        return $this->hasMany(ProductTemplate::class, 'category_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
    
}
