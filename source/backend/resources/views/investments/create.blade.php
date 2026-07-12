@extends('layouts.sfms')

@section('content')

<div class="mb-6">

    <h2 class="text-3xl font-bold">
        Add Investment
    </h2>

    <p class="text-gray-500">
        Create a new investment record.
    </p>

</div>

<form action="{{ route('investments.store') }}" method="POST">

    @csrf

    <div class="bg-white rounded-lg shadow p-6">

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block mb-2 font-semibold">
                    Investment Name
                </label>

                <input type="text"
                       name="investment_name"
                       value="{{ old('investment_name') }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Investment Type
                </label>

                <select name="investment_type"
                        class="w-full border rounded-lg p-3">

                    <option value="ASB">ASB</option>
                    <option value="Unit Trust">Unit Trust</option>
                    <option value="Gold">Gold</option>
                    <option value="EPF">EPF</option>
                    <option value="Tabung Haji">Tabung Haji</option>
                    <option value="Crypto">Crypto</option>
                    <option value="Stocks">Stocks</option>
                    <option value="Others">Others</option>

                </select>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Purchase Amount
                </label>

                <input type="number"
                       step="0.01"
                       name="purchase_amount"
                       value="{{ old('purchase_amount') }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Current Value
                </label>

                <input type="number"
                       step="0.01"
                       name="current_value"
                       value="{{ old('current_value') }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Purchase Date
                </label>

                <input type="date"
                       name="purchase_date"
                       value="{{ old('purchase_date') }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Active">Active</option>
                    <option value="Sold">Sold</option>

                </select>
            </div>

            <div class="col-span-2">

                <label class="block mb-2 font-semibold">
                    Notes
                </label>

                <textarea name="notes"
                          rows="4"
                          class="w-full border rounded-lg p-3"></textarea>

            </div>

        </div>

        <div class="mt-6">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                Save Investment

            </button>

            <a href="{{ route('investments.index') }}"
               class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </div>

</form>

@endsection