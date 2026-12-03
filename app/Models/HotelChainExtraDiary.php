<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraDiary extends Model
{
    protected $table = 'b0900_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'diary_note', 'entry_body', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
