@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Add Debt
    </h2>

    <form action="{{ route('debts.store') }}" method="POST">

        @csrf

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">Debt Name</label>

                <input type="text"
                       name="debt_name"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Debt Type</label>

                <select name="debt_type"
                        class="w-full border rounded-lg p-3">

                    <option value="Credit Card">Credit Card</option>
                    <option value="Personal Loan">Personal Loan</option>
                    <option value="Car Loan">Car Loan</option>
                    <option value="Home Loan">Home Loan</option>
                    <option value="PTPTN">PTPTN</option>
                    <option value="Other">Other</option>

                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block font-semibold mb-2">
                        Total Amount
                    </label>

                    <input type="number"
                           step="0.01"
                           name="total_amount"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Monthly Payment
                    </label>

                    <input type="number"
                           step="0.01"
                           name="monthly_payment"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">
                    Remaining Balance
                </label>

                <input type="number"
                       step="0.01"
                       name="remaining_balance"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">

                <div>

                    <label class="block font-semibold mb-2">
                        Start Date
                    </label>

                    <input type="date"
                           name="start_date"
                           class="w-full border rounded-lg p-3"
                           required>

                </div>

                <div>

                    <label class="block font-semibold mb-2">
                        Due Date
                    </label>

                    <input type="date"
                           name="due_date"
                           class="w-full border rounded-lg p-3"
                           required>

                </div>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Active">Active</option>
                    <option value="Closed">Closed</option>

                </select>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3"></textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    Save Debt

                </button>

                <a href="{{ route('debts.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                    Cancel

                </a>

            </div>

        </div>

    </form>

</div>

@endsection