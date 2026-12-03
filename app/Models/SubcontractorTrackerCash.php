<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcontractorTrackerCash extends Model
{
    protected $table = 'b0225_cash';

    protected $fillable = ['payer_name', 'due_on', 'paid_amount', 'chase_on', 'receipt_sent', 'money_note'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
