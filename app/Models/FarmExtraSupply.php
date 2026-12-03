<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExtraSupply extends Model
{
    protected $table = 'b0905_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'supply_note', 'tax_number', 'next_delivery'];

    protected $casts = ['next_delivery' => 'date'];
}
