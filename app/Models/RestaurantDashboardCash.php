<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantDashboardCash extends Model
{
    protected $table = 'b0109_cash';

    protected $fillable = ['money_title', 'due_on', 'method_name', 'money_state', 'receipt_sent', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
