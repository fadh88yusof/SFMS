<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    public function index()
    {
        $investments = Investment::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('investments.index', compact('investments'));
    }

    public function create()
    {
        return view('investments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'investment_name' => 'required|max:255',
            'investment_type' => 'required|max:255',
            'purchase_amount' => 'required|numeric|min:0',
            'current_value' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'status' => 'required',
            'notes' => 'nullable'
        ]);

        Investment::create([
            'user_id' => auth()->id(),
            'investment_name' => $request->investment_name,
            'investment_type' => $request->investment_type,
            'purchase_amount' => $request->purchase_amount,
            'current_value' => $request->current_value,
            'purchase_date' => $request->purchase_date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('investments.index')
            ->with('success', 'Investment created successfully.');
    }

    public function show(Investment $investment)
    {
        //
    }

    public function edit(Investment $investment)
    {
        abort_if($investment->user_id !== auth()->id(), 403);

        return view('investments.edit', compact('investment'));
    }

    public function update(Request $request, Investment $investment)
    {
        abort_if($investment->user_id !== auth()->id(), 403);

        $request->validate([
            'investment_name' => 'required|max:255',
            'investment_type' => 'required|max:255',
            'purchase_amount' => 'required|numeric|min:0',
            'current_value' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'status' => 'required',
            'notes' => 'nullable'
        ]);

        $investment->update($request->all());

        return redirect()
            ->route('investments.index')
            ->with('success', 'Investment updated successfully.');
    }

    public function destroy(Investment $investment)
    {
        abort_if($investment->user_id !== auth()->id(), 403);

        $investment->delete();

        return redirect()
            ->route('investments.index')
            ->with('success', 'Investment deleted successfully.');
    }
}