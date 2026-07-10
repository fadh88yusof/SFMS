<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::where('user_id', Auth::id())
            ->orderBy('due_date')
            ->get();

        return view('debts.index', compact('debts'));
    }

    public function create()
    {
        return view('debts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'debt_name' => 'required',
            'debt_type' => 'required',
            'total_amount' => 'required|numeric|min:0',
            'monthly_payment' => 'required|numeric|min:0',
            'remaining_balance' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'due_date' => 'required|date',
        ]);

        Debt::create([
            'user_id' => Auth::id(),
            'debt_name' => $request->debt_name,
            'debt_type' => $request->debt_type,
            'total_amount' => $request->total_amount,
            'monthly_payment' => $request->monthly_payment,
            'remaining_balance' => $request->remaining_balance,
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('debts.index')
            ->with('success', 'Debt added successfully.');
    }

    public function show(Debt $debt)
    {
        //
    }

    public function edit(Debt $debt)
    {
        if ($debt->user_id != Auth::id()) {
            abort(403);
        }

        return view('debts.edit', compact('debt'));
    }

    public function update(Request $request, Debt $debt)
    {
        if ($debt->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'debt_name' => 'required',
            'debt_type' => 'required',
            'total_amount' => 'required|numeric|min:0',
            'monthly_payment' => 'required|numeric|min:0',
            'remaining_balance' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'due_date' => 'required|date',
        ]);

        $debt->update([
            'debt_name' => $request->debt_name,
            'debt_type' => $request->debt_type,
            'total_amount' => $request->total_amount,
            'monthly_payment' => $request->monthly_payment,
            'remaining_balance' => $request->remaining_balance,
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('debts.index')
            ->with('success', 'Debt updated successfully.');
    }

    public function destroy(Debt $debt)
    {
        if ($debt->user_id != Auth::id()) {
            abort(403);
        }

        $debt->delete();

        return redirect()
            ->route('debts.index')
            ->with('success', 'Debt deleted successfully.');
    }
}