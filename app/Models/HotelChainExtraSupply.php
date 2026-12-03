<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraSupply extends Model
{
    protected $table = 'b0900_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'warehouse_name', 'next_delivery', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
