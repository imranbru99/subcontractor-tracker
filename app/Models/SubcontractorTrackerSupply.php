<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerSupply extends Model
{
    protected $table = 'b0225_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
