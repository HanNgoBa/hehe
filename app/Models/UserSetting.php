<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id', 
        'map_lat', 
        'map_lng', 
        'map_zoom', 
        'allowed_domains'
    ];

    protected $casts = [
        'map_lat' => 'float',
        'map_lng' => 'float',
        'map_zoom' => 'integer',
        'allowed_domains' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
