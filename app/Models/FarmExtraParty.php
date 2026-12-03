<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExtraParty extends Model
{
    protected $table = 'b0905_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'credit_ok', 'opened_on', 'window_end'];

    protected $casts = ['credit_ok' => 'boolean', 'opened_on' => 'date', 'window_end' => 'datetime'];
}
