<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorRecord extends Model
{
    protected $table = 'b0086_record';

    protected $fillable = ['recipe_name', 'portion_count', 'food_cost', 'tested_on', 'ticket_no', 'approved_flag'];

    protected $casts = ['food_cost' => 'decimal:2', 'tested_on' => 'date', 'approved_flag' => 'boolean'];
}
