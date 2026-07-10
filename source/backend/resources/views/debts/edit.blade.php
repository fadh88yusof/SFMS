@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Edit Debt
    </h2>

    <form action="{{ route('debts.update', $debt) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">Debt Name</label>

                <input type="text"
                       name="debt_name"
                       value="{{ old('debt_name', $debt->debt_name) }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Debt Type</label>

                <select name="debt_type"
                        class="w-full border rounded-lg p-3">

                    @php
                        $types = [
                            'Credit Card',
                            'Personal Loan',
                            'Car Loan',
                            'Home Loan',
                            'PTPTN',
                            'Other'
                        ];
                    @endphp

                    @foreach($types as $type)
                        <option value="{{ $type }}"
                            {{ old('debt_type', $debt->debt_type) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block font-semibold mb-2">Total Amount</label>

                    <input type="number"
                           step="0.01"
                           name="total_amount"
                           value="{{ old('total_amount', $debt->total_amount) }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Monthly Payment</label>

                    <input type="number"
                           step="0.01"
                           name="monthly_payment"
                           value="{{ old('monthly_payment', $debt->monthly_payment) }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">Remaining Balance</label>

                <input type="number"
                       step="0.01"
                       name="remaining_balance"
                       value="{{ old('remaining_balance', $debt->remaining_balance) }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">

                <div>
                    <label class="block font-semibold mb-2">Start Date</label>

                    <input type="date"
                           name="start_date"
                           value="{{ old('start_date', $debt->start_date) }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Due Date</label>

                    <input type="date"
                           name="due_date"
                           value="{{ old('due_date', $debt->due_date) }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">Status</label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Active"
                        {{ old('status', $debt->status) == 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Closed"
                        {{ old('status', $debt->status) == 'Closed' ? 'selected' : '' }}>
                        Closed
                    </option>

                </select>

            </div>

            <div class="mt-4">

                <label class="block font-semibold mb-2">Notes</label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('notes', $debt->notes) }}</textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                    Update Debt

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