@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Add Expense
    </h2>

    <form action="{{ route('expenses.store') }}" method="POST">

        @csrf

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Expense Date
                </label>

                <input type="date"
                       name="expense_date"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Category
                </label>

                <input type="text"
                       name="category"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Description
                </label>

                <input type="text"
                       name="description"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Amount
                </label>

                <input type="number"
                       step="0.01"
                       name="amount"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
    <label class="block font-semibold mb-2">
        Payment Method
    </label>

    <select name="payment_method"
            class="w-full border rounded-lg p-3">

        <option value="">-- Select Payment Method --</option>
        <option value="Cash">Cash</option>
        <option value="Bank Transfer">Bank Transfer</option>
        <option value="Credit Card">Credit Card</option>
        <option value="Debit Card">Debit Card</option>
        <option value="E-Wallet">E-Wallet</option>

    </select>
</div>


<div class="mb-4">
    <label class="block font-semibold mb-2">
        Reference No
    </label>

    <input type="text"
           name="reference_no"
           class="w-full border rounded-lg p-3">
</div>
          

<div class="mb-4">
    <label class="block font-semibold mb-2">
        Notes
    </label>

    <textarea
        name="notes"
        rows="4"
        class="w-full border rounded-lg p-3"></textarea>
</div>

                <button
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                    Save Expense

                </button>

            </div>

        </div>

    </form>

</div>

@endsection