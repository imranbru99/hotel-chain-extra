<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraRecord extends Model
{
    protected $table = 'b0900_record';

    protected $fillable = ['folio_no', 'room_code', 'room_rate', 'qty_done', 'priority_band', 'window_start'];

    protected $casts = ['room_rate' => 'decimal:2', 'window_start' => 'datetime'];
}
