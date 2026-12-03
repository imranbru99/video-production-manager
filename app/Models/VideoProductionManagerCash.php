<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerCash extends Model
{
    protected $table = 'b0858_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'due_on', 'tax_amount', 'chase_on'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
