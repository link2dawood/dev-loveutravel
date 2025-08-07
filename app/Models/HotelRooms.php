<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotelRooms extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'hotel_rooms';
    protected $guarded = [];

    public function hotel()
    {
        return $this->belongsTo('App\Models\Hotels','Hotel_id');
    }
}
