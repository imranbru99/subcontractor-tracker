<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerDiary extends Model
{
    protected $table = 'b0225_diary';

    protected $fillable = ['location_name', 'entry_body', 'minutes_spent', 'cost_impact', 'public_flag', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
