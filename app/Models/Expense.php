<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'bar_id',
        'title',
        'amount',
        'description',
        'type',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }
}
