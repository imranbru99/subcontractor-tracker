<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerCrew extends Model
{
    protected $table = 'b0225_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'review_on', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
