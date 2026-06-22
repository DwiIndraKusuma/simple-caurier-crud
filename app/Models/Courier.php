<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'level',
        'vehicle_type',
        'license_plate',
        'registered_at',
    ];

    protected $casts = [
        'level' => 'integer',
        'registered_at' => 'date',
    ];
}