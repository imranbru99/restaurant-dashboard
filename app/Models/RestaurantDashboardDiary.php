<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardDiary extends Model
{
    protected $table = 'b0109_diary';

    protected $fillable = ['entry_title', 'location_name', 'severity', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
