<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $fillable = [

        'user_id',

        'investment_name',

        'investment_type',

        'purchase_amount',

        'current_value',

        'purchase_date',

        'status',

        'notes',

    ];
}