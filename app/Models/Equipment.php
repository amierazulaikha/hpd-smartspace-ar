<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $fillable = [
        'room_id',
        'equipment_name',
        'quantity',
        'condition',
        'description',
        'image',
        'is_active',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}