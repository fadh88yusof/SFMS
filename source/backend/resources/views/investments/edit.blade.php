@extends('layouts.sfms')

@section('content')

<div class="mb-6">

    <h2 class="text-3xl font-bold">
        Edit Investment
    </h2>

    <p class="text-gray-500">
        Update your investment information.
    </p>

</div>

<form action="{{ route('investments.update', $investment) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-lg shadow p-6">

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block mb-2 font-semibold">
                    Investment Name
                </label>

                <input
                    type="text"
                    name="investment_name"
                    value="{{ old('investment_name', $investment->investment_name) }}"
                    class="w-full border rounded-lg p-3"
                    required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Investment Type
                </label>

                <select
                    name="investment_type"
                    class="w-full border rounded-lg p-3">

                    @php
                        $types = [
                            'ASB',
                            'Unit Trust',
                            'Gold',
                            'EPF',
                            'Tabung Haji',
                            'Crypto',
                            'Stocks',
                            'Others'
                        ];
                    @endphp

                    @foreach($types as $type)

                        <option
                            value="{{ $type }}"
                            {{ $investment->investment_type == $type ? 'selected' : '' }}>

                            {{ $type }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Purchase Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="purchase_amount"
                    value="{{ old('purchase_amount', $investment->purchase_amount) }}"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Current Value
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="current_value"
                    value="{{ old('current_value', $investment->current_value) }}"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Purchase Date
                </label>

                <input
                    type="date"
                    name="purchase_date"
                    value="{{ old('purchase_date', $investment->purchase_date) }}"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option value="Active"
                        {{ $investment->status == 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Sold"
                        {{ $investment->status == 'Sold' ? 'selected' : '' }}>
                        Sold
                    </option>

                </select>

            </div>

            <div class="col-span-2">

                <label class="block mb-2 font-semibold">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('notes', $investment->notes) }}</textarea>

            </div>

        </div>

        <div class="mt-6">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Update Investment

            </button>

            <a
                href="{{ route('investments.index') }}"
                class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </div>

</form>

@endsection