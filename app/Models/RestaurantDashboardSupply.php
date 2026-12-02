<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardSupply extends Model
{
    protected $table = 'b0109_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'next_delivery', 'contact_name', 'min_order', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
