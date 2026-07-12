<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Budget;
use App\Models\Debt;
use App\Models\Saving;
use App\Models\Investment;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        /*
        |--------------------------------------------------------------------------
        | Financial Summary
        |--------------------------------------------------------------------------
        */

        $totalIncome = Income::where('user_id', $userId)->sum('amount');

        $totalExpense = Expense::where('user_id', $userId)->sum('amount');

        $totalBudget = Budget::where('user_id', $userId)->sum('budget_amount');

        $totalDebt = Debt::where('user_id', $userId)->sum('remaining_balance');
$totalInvestment = Investment::where('user_id', $userId)
    ->sum('current_value');

$totalInvestmentCost = Investment::where('user_id', $userId)
    ->sum('purchase_amount');
        
        $totalSaving = $totalIncome - $totalExpense;

       $netWorth = $totalSaving + $totalInvestment - $totalDebt;

        $savingRate = 0;

        $investmentROI = 0;

if ($totalInvestmentCost > 0) {

    $investmentROI =
        (($totalInvestment - $totalInvestmentCost)
        / $totalInvestmentCost) * 100;

}

        if ($totalIncome > 0) {
            $savingRate = ($totalSaving / $totalIncome) * 100;
        }

        /*
        |--------------------------------------------------------------------------
        | Recent Transactions
        |--------------------------------------------------------------------------
        */

        $recentIncome = Income::where('user_id', $userId)
            ->selectRaw("
                income_date as transaction_date,
                description,
                amount,
                'Income' as transaction_type
            ")
            ->get();

        $recentExpense = Expense::where('user_id', $userId)
            ->selectRaw("
                expense_date as transaction_date,
                description,
                amount,
                'Expense' as transaction_type
            ")
            ->get();

        $recentTransactions = $recentIncome
            ->concat($recentExpense)
            ->sortByDesc('transaction_date')
            ->take(10);

        /*
        |--------------------------------------------------------------------------
        | Upcoming Debts
        |--------------------------------------------------------------------------
        */

        $upcomingDebts = Debt::where('user_id', $userId)
            ->where('status', 'Active')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Active Debts
        |--------------------------------------------------------------------------
        */

        $activeDebts = Debt::where('user_id', $userId)
            ->where('status', 'Active')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Saving Summary
        |--------------------------------------------------------------------------
        */

        $totalSavingTarget = Saving::where('user_id', $userId)
            ->sum('target_amount');

        $totalCurrentSaving = Saving::where('user_id', $userId)
            ->sum('current_amount');

        $savingGoals = Saving::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Chart
        |--------------------------------------------------------------------------
        */

        $chartLabels = ['Income', 'Expense'];

        $chartData = [
            $totalIncome,
            $totalExpense
        ];

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'totalBudget',
            'totalDebt',
            'totalSaving',
            'netWorth',
            'savingRate',
            'recentTransactions',
            'upcomingDebts',
            'activeDebts',
            'totalSavingTarget',
            'totalCurrentSaving',
            'savingGoals',
            'chartLabels',
            'chartData',
            'totalInvestment',
            'investmentROI',
        ));
    }
}