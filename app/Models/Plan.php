<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name', 
        'price', 
        'locator_limit', 
        'duration_days',
        'is_active'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
