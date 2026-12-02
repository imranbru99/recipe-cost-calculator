<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeCostCalculatorSupply extends Model
{
    protected $table = 'b0086_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'min_order', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
