<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExtraCash extends Model
{
    protected $table = 'b0905_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'tax_amount', 'paid_amount', 'money_state', 'chase_on'];

    protected $casts = ['approved_flag' => 'boolean', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
