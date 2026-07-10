@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Edit Expense
    </h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('expenses.update', $expense->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Income Date
                </label>

                <input
                    type="date"
                    name="expense_date"
                    value="{{ old('expense_date', $expense->expense_date) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    value="{{ old('category', $expense->category) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Description
                </label>

                <input
                    type="text"
                    name="description"
                    value="{{ old('description', $expense->description) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    value="{{ old('amount', $expense->amount) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Payment Method
                </label>

                <select
                    name="payment_method"
                    class="w-full border rounded-lg p-3">

                    <option value="">-- Select Payment Method --</option>

                    <option value="Cash"
                        @selected(old('payment_method', $expense->payment_method) == 'Cash')>
                        Cash
                    </option>

                    <option value="Bank Transfer"
                        @selected(old('payment_method', $expense->payment_method) == 'Bank Transfer')>
                        Bank Transfer
                    </option>

                    <option value="Credit Card"
                        @selected(old('payment_method', $expense->payment_method) == 'Credit Card')>
                        Credit Card
                    </option>

                    <option value="Debit Card"
                        @selected(old('payment_method', $expense->payment_method) == 'Debit Card')>
                        Debit Card
                    </option>

                    <option value="E-Wallet"
                        @selected(old('payment_method', $expense->payment_method) == 'E-Wallet')>
                        E-Wallet
                    </option>

                </select>

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Reference No
                </label>

                <input
                    type="text"
                    name="reference_no"
                    value="{{ old('reference_no', $expense->reference_no) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('notes', $expense->notes) }}</textarea>

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    Update Income

                </button>

                <a href="{{ route('incomes.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                    Cancel

                </a>

            </div>

        </div>

    </form>

</div>

@endsection