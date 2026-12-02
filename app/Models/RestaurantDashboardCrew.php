<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardCrew extends Model
{
    protected $table = 'b0109_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'hours_week', 'skill_name', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
