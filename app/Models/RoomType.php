<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'description',
        'price_per_night',
        'occupancy_limit',
        'inventory',
        'images',
        'amenities',
    ];

    protected $casts = [
        'images' => 'array',      // auto convert JSON to array
        'amenities' => 'array',   // auto convert JSON to array
        'price_per_night' => 'decimal:2',
    ];

    /** Relations */
    public function images()
    {
        return $this->hasMany(RoomTypeImage::class);
    }

    public function availabilities()
    {
        return $this->hasMany(RoomTypeAvailability::class);
    }
}
