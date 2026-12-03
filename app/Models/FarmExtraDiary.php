<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExtraDiary extends Model
{
    protected $table = 'b0905_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'owner_name', 'location_name', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
