@extends('layouts.sfms')

@section('content')

<div class="mb-6">

    <div class="bg-white rounded-lg shadow p-6">

        <h2 class="text-2xl font-bold">
            Welcome, {{ Auth::user()->name }}
        </h2>

        <p class="text-gray-500 mt-2">
            Manage your personal finance efficiently.
        </p>

    </div>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Total Income</h4>
        <p class="text-3xl font-bold text-green-600 mt-3">
           RM {{ number_format($totalIncome,2) }}
        </p>
    </div>

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Total Expense</h4>
        <p class="text-3xl font-bold text-red-600 mt-3">
           RM {{ number_format($totalExpense,2) }}
        </p>
    </div>

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Total Savings</h4>
        <p class="text-3xl font-bold text-blue-600 mt-3">
            RM {{ number_format($totalSaving,2) }}
        </p>
    </div>

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Outstanding Debt</h4>
        <p class="text-3xl font-bold text-yellow-600 mt-3">
            RM 0.00
        </p>
    </div>

</div>

<div class="bg-white rounded-lg shadow border p-6 mt-8">

    <h3 class="text-xl font-bold">
        Recent Transactions
    </h3>

   @if($recentTransactions->count())

<table class="w-full mt-4">

    <thead>

        <tr class="border-b">

            <th class="text-left py-2">Date</th>
            <th class="text-left py-2">Description</th>
            <th class="text-right py-2">Amount</th>

        </tr>

    </thead>

    <tbody>

    @foreach($recentTransactions as $transaction)

        <tr class="border-b">

            <td class="py-2">
                {{ \Carbon\Carbon::parse($transaction->income_date)->format('d/m/Y') }}
            </td>

            <td>
                {{ $transaction->description }}
            </td>

            <td class="text-right text-green-600 font-bold">
                RM {{ number_format($transaction->amount, 2) }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@else

<p class="text-gray-500 mt-4">
    No transaction available.
</p>

@endif

</div>

<div class="bg-white rounded-lg shadow border p-6 mt-6">

    <h3 class="text-xl font-bold">
        Upcoming Payment Reminder
    </h3>

    <p class="text-gray-500 mt-4">
        No reminder available.
    </p>

</div>

@endsection