<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function hotel_rooms()
    {
        return $this->belongsTo('App\Models\HotelRooms','room_id');
    }
}
