<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kundali extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'birth_datetime', 'birth_place', 'kundali_data'
    ];

    protected $casts = [
        'birth_datetime' => 'datetime',
        'kundali_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}