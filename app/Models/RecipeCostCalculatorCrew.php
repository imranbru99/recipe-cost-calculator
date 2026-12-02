<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorCrew extends Model
{
    protected $table = 'b0086_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'station_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
