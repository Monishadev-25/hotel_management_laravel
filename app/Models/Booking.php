<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'user_id',
        'room_type_id',
        'check_in',
        'check_out',
        'guests',
        'rooms',
        'total_price',
        'status',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function roomType() {
        return $this->belongsTo(RoomType::class);
    }

}
