<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'user_id',
        'expense_date',
        'category',
        'description',
        'amount',
        'payment_method',
        'reference_no',
        'notes',
    ];
}