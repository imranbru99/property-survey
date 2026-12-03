<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveyParty extends Model
{
    protected $table = 'b0434_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'handler_name', 'tax_amount', 'source_name'];

    protected $casts = ['since_on' => 'date', 'tax_amount' => 'decimal:2'];
}
