<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Budget;

class DashboardController extends Controller
{
    public function index()
{
    $totalIncome = Income::where('user_id', auth()->id())
        ->sum('amount');

    $totalExpense = Expense::where('user_id', auth()->id())
        ->sum('amount');

    $totalBudget = Budget::where('user_id', auth()->id())
        ->sum('budget_amount');

    $totalSaving = $totalIncome - $totalExpense;

    $recentTransactions = Income::where('user_id', auth()->id())
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalIncome',
        'totalExpense',
        'totalBudget',
        'totalSaving',
        'recentTransactions'
    ));
}
}