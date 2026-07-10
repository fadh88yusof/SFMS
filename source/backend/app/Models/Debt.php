<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = [

        'user_id',

        'debt_name',

        'debt_type',

        'total_amount',

        'monthly_payment',

        'remaining_balance',

        'start_date',

        'due_date',

        'status',

        'notes',

    ];
}