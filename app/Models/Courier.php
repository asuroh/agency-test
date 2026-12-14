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
        'is_active',
    ];
    
    protected $casts = [
        'level' => 'integer',
        'is_active' => 'boolean',
    ];
}
