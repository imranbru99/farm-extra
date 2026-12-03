<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExtraRecord extends Model
{
    protected $table = 'b0905_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'opened_on', 'window_end', 'external_ref'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'opened_on' => 'date', 'window_end' => 'datetime'];
}
