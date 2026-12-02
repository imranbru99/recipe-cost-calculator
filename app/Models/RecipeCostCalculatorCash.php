<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorCash extends Model
{
    protected $table = 'b0086_cash';

    protected $fillable = ['money_title', 'issued_on', 'chase_on', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
