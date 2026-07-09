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
            RM 0.00
        </p>
    </div>

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Total Expense</h4>
        <p class="text-3xl font-bold text-red-600 mt-3">
            RM 0.00
        </p>
    </div>

    <div class="bg-white rounded-lg shadow border p-5">
        <h4 class="text-gray-500 font-semibold">Total Savings</h4>
        <p class="text-3xl font-bold text-blue-600 mt-3">
            RM 0.00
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

    <p class="text-gray-500 mt-4">
        No transaction available.
    </p>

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