<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraParty extends Model
{
    protected $table = 'b0900_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'since_on', 'balance_due', 'external_ref'];

    protected $casts = ['since_on' => 'date', 'balance_due' => 'decimal:2'];
}
