<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveyDiary extends Model
{
    protected $table = 'b0434_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'owner_name', 'location_name', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
