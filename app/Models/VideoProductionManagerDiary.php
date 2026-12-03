<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerDiary extends Model
{
    protected $table = 'b0858_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'minutes_spent', 'cost_impact', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
