@extends('layouts.sfms')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-6">
        Edit Budget
    </h2>

    <form action="{{ route('budgets.update', $budget) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">Category</label>
                <input type="text"
                       name="category"
                       value="{{ old('category', $budget->category) }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Budget Amount</label>
                <input type="number"
                       step="0.01"
                       name="budget_amount"
                       value="{{ old('budget_amount', $budget->budget_amount) }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block font-semibold mb-2">Month</label>

                    <select name="month"
                            class="w-full border rounded-lg p-3">

                        @for($i=1;$i<=12;$i++)
                            <option value="{{ $i }}"
                                {{ $budget->month == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m',$i)->format('F') }}
                            </option>
                        @endfor

                    </select>

                </div>

                <div>

                    <label class="block font-semibold mb-2">Year</label>

                    <input type="number"
                           name="year"
                           value="{{ old('year',$budget->year) }}"
                           class="w-full border rounded-lg p-3">

                </div>

            </div>

            

            <div class="mt-6">

                <button type="submit"
    style="background:red;color:white;padding:15px 30px;border-radius:8px;">

    Update Budget

</button>

            </div>

        </div>

    </form>

</div>

@endsection