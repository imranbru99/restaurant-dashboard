<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardRecord extends Model
{
    protected $table = 'b0109_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'priority_band', 'external_ref', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
