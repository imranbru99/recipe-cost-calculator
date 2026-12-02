<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorParty extends Model
{
    protected $table = 'b0086_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'credit_ok', 'priority_band'];

    protected $casts = ['house_account' => 'boolean', 'credit_ok' => 'boolean'];
}
