<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    protected $table = 'professors'; // 🔴 أضف هذا السطر صراحة

    protected $fillable = [
        'name',
        'email',
        'specialization',
    ];
}
