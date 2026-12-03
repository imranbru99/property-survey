<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveyCash extends Model
{
    protected $table = 'b0434_cash';

    protected $fillable = ['currency_code', 'money_note', 'tax_amount', 'paid_amount', 'money_state', 'chase_on'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
