<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProductionManagerCrew extends Model
{
    protected $table = 'b0858_crew';

    protected $fillable = ['badge_code', 'crew_note', 'language_name', 'hourly_rate', 'hours_week', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
