<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'image_path',
    ];

    public function category()
    {
        return $this->belongsTo(ProductTemplateCategory::class, 'category_id');
    }

}
