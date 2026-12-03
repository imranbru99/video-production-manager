<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerRecord extends Model
{
    protected $table = 'b0858_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'money_amount', 'balance_due'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date', 'money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
