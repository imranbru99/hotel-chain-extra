<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelChainExtraCash extends Model
{
    protected $table = 'b0900_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'approved_flag', 'money_note', 'net_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'net_amount' => 'decimal:2'];
}
