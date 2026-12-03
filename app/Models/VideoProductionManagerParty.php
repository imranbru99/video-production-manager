<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerParty extends Model
{
    protected $table = 'b0858_party';

    protected $fillable = ['account_name', 'contact_name', 'handler_name', 'tax_amount', 'condition_note', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
