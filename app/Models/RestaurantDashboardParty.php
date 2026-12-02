<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardParty extends Model
{
    protected $table = 'b0109_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'credit_ok', 'renewal_on'];

    protected $casts = ['credit_ok' => 'boolean', 'renewal_on' => 'date'];
}
