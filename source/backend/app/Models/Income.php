<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $fillable = [
        'user_id',
        'income_date',
        'category',
        'description',
        'amount',
        'payment_method',
        'reference_no',
        'notes',
    ];
}