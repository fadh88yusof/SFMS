<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = Income::where('user_id', Auth::id())->sum('amount');

        $totalExpense = Expense::where('user_id', Auth::id())->sum('amount');

        $totalSavings = $totalIncome - $totalExpense;

        $recentTransactions = Income::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'totalSavings',
            'recentTransactions'
        ));
    }
}