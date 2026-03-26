<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'name', 
        'phone', 
        'address', 
        'latitude', 
        'longitude',
        'is_active',
        'user_id',
        'city',
        'state',
        'zip_code',
        'country',
        'open_hours',
        'weblink',
        'booking_url',
        'page_details',
        'gmail',
        'img_local',
        'icon_local',
    ];
}
