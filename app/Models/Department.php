<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;   // ⬅️ هذا السطر مهم جدًا

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
