<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySurveyCrew extends Model
{
    protected $table = 'b0434_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'badge_code', 'language_name', 'hired_on'];

    protected $casts = ['overtime_ok' => 'boolean', 'hired_on' => 'date'];
}
