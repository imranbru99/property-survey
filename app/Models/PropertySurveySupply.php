<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveySupply extends Model
{
    protected $table = 'b0434_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'supply_note', 'currency_code', 'next_delivery'];

    protected $casts = ['next_delivery' => 'date'];
}
