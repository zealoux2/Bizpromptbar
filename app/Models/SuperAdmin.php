<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','is_active'];

    protected $hidden = ['password','remember_token'];

    protected $casts = ['password' => 'hashed','is_active' => 'boolean'];
}
