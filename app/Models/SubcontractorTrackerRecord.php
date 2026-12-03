<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerRecord extends Model
{
    protected $table = 'b0225_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'priority_band', 'money_amount', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
