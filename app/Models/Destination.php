<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'location',
        'description',
        'image',
        'ticket_price',
        'opening_hours',
        'facilities',
        'whatsapp',
        'map',
        'gallery',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];
}
