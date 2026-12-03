<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveyRecord extends Model
{
    protected $table = 'b0434_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'listing_note', 'condition_note'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean'];
}
