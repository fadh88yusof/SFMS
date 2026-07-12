<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $savings = Saving::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('savings.index', compact('savings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('savings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'saving_name'   => 'required|max:255',
            'target_amount' => 'required|numeric|min:0',
            'current_amount'=> 'required|numeric|min:0',
            'target_date'   => 'required|date',
            'status'        => 'required',
            'notes'         => 'nullable'
        ]);

        Saving::create([
            'user_id'        => auth()->id(),
            'saving_name'    => $request->saving_name,
            'target_amount'  => $request->target_amount,
            'current_amount' => $request->current_amount,
            'target_date'    => $request->target_date,
            'status'         => $request->status,
            'notes'          => $request->notes,
        ]);

        return redirect()
            ->route('savings.index')
            ->with('success', 'Saving Goal created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Saving $saving)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Saving $saving)
    {
        abort_if($saving->user_id !== auth()->id(), 403);

        return view('savings.edit', compact('saving'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Saving $saving)
    {
        abort_if($saving->user_id !== auth()->id(), 403);

        $request->validate([
            'saving_name'   => 'required|max:255',
            'target_amount' => 'required|numeric|min:0',
            'current_amount'=> 'required|numeric|min:0',
            'target_date'   => 'required|date',
            'status'        => 'required',
            'notes'         => 'nullable'
        ]);

        $saving->update($request->all());

        return redirect()
            ->route('savings.index')
            ->with('success', 'Saving Goal updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Saving $saving)
    {
        abort_if($saving->user_id !== auth()->id(), 403);

        $saving->delete();

        return redirect()
            ->route('savings.index')
            ->with('success', 'Saving Goal deleted successfully.');
    }
}