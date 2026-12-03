<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraCrew extends Model
{
    protected $table = 'b0900_crew';

    protected $fillable = ['badge_code', 'crew_note', 'language_name', 'hired_on', 'hours_week', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
