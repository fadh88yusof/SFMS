<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
{
    $budgets = Budget::where('user_id', Auth::id())
        ->orderBy('category')
        ->get();

    foreach ($budgets as $budget) {

        $used = \App\Models\Expense::where('user_id', Auth::id())
            ->where('category', $budget->category)
            ->whereMonth('expense_date', $budget->month)
            ->whereYear('expense_date', $budget->year)
            ->sum('amount');

        $budget->used = $used;
        $budget->remaining = $budget->budget_amount - $used;

        $budget->percentage =
            $budget->budget_amount > 0
            ? round(($used / $budget->budget_amount) * 100)
            : 0;
    }

    return view('budgets.index', compact('budgets'));
}

    public function create()
    {
        return view('budgets.create');
    }

    public function store(Request $request)
    {
    // dd($request->all());  
  $budget = Budget::create([
    'user_id' => Auth::id(),
    'category' => $request->category,
    'budget_amount' => $request->budget_amount,
    'month' => $request->month,
    'year' => $request->year,
]);

dd($budget);

        Budget::create([
            'user_id' => Auth::id(),
            'category' => $request->category,
            'budget_amount' => $request->budget_amount,
            'month' => $request->month,
            'year' => $request->year,
        ]);

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget added successfully.');
    }

    public function show(Budget $budget)
    {
        //
    }

    public function edit(Budget $budget)
    {
        if ($budget->user_id != Auth::id()) {
            abort(403);
        }

        return view('budgets.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        if ($budget->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'category' => 'required',
            'budget_amount' => 'required|numeric|min:0',
            'month' => 'required|integer',
            'year' => 'required|integer',
        ]);

        $budget->update($request->only([
            'category',
            'budget_amount',
            'month',
            'year',
        ]));

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget updated successfully.');
    }

    public function destroy(Budget $budget)
    {
        if ($budget->user_id != Auth::id()) {
            abort(403);
        }

        $budget->delete();

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget deleted successfully.');
    }
}