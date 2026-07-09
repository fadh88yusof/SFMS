@extends('layouts.sfms')

@section('content')

<div class="flex justify-between items-center mb-6">

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">

    {{ session('success') }}

</div>

@endif

    <div>
        <h2 class="text-3xl font-bold">Income Management</h2>
        <p class="text-gray-500">
            Manage all your income records.
        </p>
    </div>

    <a href="{{ route('incomes.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Income

    </a>

</div>

<div class="bg-white rounded-lg shadow border">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="text-left p-4">Date</th>
                <th class="text-left p-4">Category</th>
                <th class="text-left p-4">Description</th>
                <th class="text-right p-4">Amount</th>
                <th class="text-left p-4">Payment Method</th>
                <th class="text-center p-4">Action</th>

            </tr>

        </thead>

        <tbody>

@forelse($incomes as $income)

<tr class="border-b hover:bg-gray-50">

    <td class="p-4">
        {{ \Carbon\Carbon::parse($income->income_date)->format('d/m/Y') }}
    </td>

    <td class="p-4">
        {{ $income->category }}
    </td>

    <td class="p-4">
        {{ $income->description }}
    </td>

    <td class="p-4 text-right font-semibold text-green-600">
        RM {{ number_format($income->amount,2) }}
    </td>

    <td class="p-4">
        {{ $income->payment_method }}
    </td>

    <td class="p-4 text-center">
        <button class="text-blue-600">Edit</button>
        |
        <button class="text-red-600">Delete</button>
    </td>

</tr>

@empty

<tr>
    <td colspan="6" class="text-center p-8 text-gray-500">
        No income record found.
    </td>
</tr>

@endforelse

</tbody>

    </table>

</div>

@endsection