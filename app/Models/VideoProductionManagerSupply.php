<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerSupply extends Model
{
    protected $table = 'b0858_supply';

    protected $fillable = ['contact_name', 'contract_until', 'last_cost', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
