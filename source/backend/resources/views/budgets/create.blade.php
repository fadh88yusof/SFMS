@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Add Budget
    </h2>

    <form action="{{ route('budgets.store') }}" method="POST">

        @csrf

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Budget Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="budget_amount"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div>

                    <label class="block font-semibold mb-2">
                        Month
                    </label>

                    <select
                        name="month"
                        class="w-full border rounded-lg p-3">

                        @for($i=1;$i<=12;$i++)
                            <option value="{{ $i }}">
                                {{ DateTime::createFromFormat('!m',$i)->format('F') }}
                            </option>
                        @endfor

                    </select>

                </div>

                <div>

                    <label class="block font-semibold mb-2">
                        Year
                    </label>

                    <input
                        type="number"
                        name="year"
                        value="{{ date('Y') }}"
                        class="w-full border rounded-lg p-3">

                </div>

            </div>

            <div class="mt-6">

                <button
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                    Save Budget

                </button>

            </div>

        </div>

    </form>

</div>

@endsection