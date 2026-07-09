<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
public function index()
{
    $incomes = Income::where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('incomes.index', compact('incomes'));
}

   public function create()
{
    return view('incomes.create');
}

   public function store(Request $request)
{
    $request->validate([
        'income_date' => 'required',
        'category' => 'required',
        'description' => 'required',
        'amount' => 'required|numeric|min:0',
        'payment_method' => 'required',

    ]);

   Income::create([
    'user_id'     => Auth::id(),
    'income_date' => $request->income_date,
    'category'    => $request->category,
    'description' => $request->description,
    'amount'      => $request->amount,
     'payment_method' => $request->payment_method,
        'reference_no'   => $request->reference_no,
        'notes'          => $request->notes,
]);

    return redirect()
        ->route('incomes.index')
        ->with('success', 'Income added successfully.');
}

    public function show(Income $income)
    {
    }

   public function edit(Income $income)
{
    if ($income->user_id != auth()->id()) {
        abort(403);
    }

    return view('incomes.edit', compact('income'));
}

    public function update(Request $request, Income $income)
{
    if ($income->user_id != auth()->id()) {
        abort(403);
    }

    $request->validate([
        'income_date' => 'required|date',
        'category' => 'required',
        'description' => 'required',
        'amount' => 'required|numeric|min:0',
        'payment_method' => 'required',
    ]);

    $income->update([
        'income_date' => $request->income_date,
        'category' => $request->category,
        'description' => $request->description,
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
        'reference_no' => $request->reference_no,
        'notes' => $request->notes,
    ]);

    return redirect()
        ->route('incomes.index')
        ->with('success', 'Income updated successfully.');
}

    public function destroy(Income $income)
{
    if ($income->user_id != auth()->id()) {
        abort(403);
    }

    $income->delete();

    return redirect()
        ->route('incomes.index')
        ->with('success', 'Income deleted successfully.');
}
}