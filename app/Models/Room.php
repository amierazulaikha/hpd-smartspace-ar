<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room_name',
        'room_code',
        'description',
        'location',
        'pic_name',
        'pic_role',
        'pic_phone',
        'marker_image',
        'is_active',
    ];

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }
}