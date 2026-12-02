<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorDiary extends Model
{
    protected $table = 'b0086_diary';

    protected $fillable = ['entry_title', 'owner_name', 'entry_body', 'severity', 'cost_impact', 'public_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
