<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerParty extends Model
{
    protected $table = 'b0225_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'channel_name', 'balance_due', 'approved_flag'];

    protected $casts = ['balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
