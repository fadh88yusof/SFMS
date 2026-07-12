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

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <!-- Income -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            💰 Total Income
        </h4>

        <p class="text-3xl font-bold text-green-600 mt-3">
            RM {{ number_format($totalIncome,2) }}
        </p>

    </div>

    <!-- Expense -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            💸 Total Expense
        </h4>

        <p class="text-3xl font-bold text-red-600 mt-3">
            RM {{ number_format($totalExpense,2) }}
        </p>

    </div>

    <!-- Budget -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            📊 Total Budget
        </h4>

        <p class="text-3xl font-bold text-indigo-600 mt-3">
            RM {{ number_format($totalBudget,2) }}
        </p>

    </div>

    <!-- Debt -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            💳 Outstanding Debt
        </h4>

        <p class="text-3xl font-bold text-yellow-600 mt-3">
            RM {{ number_format($totalDebt,2) }}
        </p>

    </div>

    <!-- Net Worth -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            💵 Net Worth
        </h4>

        <p class="text-3xl font-bold text-purple-600 mt-3">
            RM {{ number_format($netWorth,2) }}
        </p>

    </div>

    <div class="bg-white rounded-lg shadow border p-5">

    <h4 class="text-gray-500 font-semibold">
        📈 Investment ROI
    </h4>

    <p class="text-3xl font-bold
        {{ $investmentROI >= 0 ? 'text-green-600' : 'text-red-600' }}
        mt-3">

        {{ number_format($investmentROI,2) }}%

    </p>

</div>

    <!-- Saving Rate -->

    <div class="bg-white rounded-lg shadow border p-5">

        <h4 class="text-gray-500 font-semibold">
            📈 Saving Rate
        </h4>

        <p class="text-3xl font-bold text-emerald-600 mt-3">
            {{ number_format($savingRate,1) }}%
        </p>

    </div>

    <div class="bg-white rounded-lg shadow border p-5">

    <h4 class="text-gray-500 font-semibold">
        💼 Total Investment
    </h4>

    <p class="text-3xl font-bold text-indigo-600 mt-3">
        RM {{ number_format($totalInvestment,2) }}
    </p>

</div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

    <!-- Recent Transactions -->

    <div class="bg-white rounded-lg shadow border p-6">

        <h3 class="text-xl font-bold mb-4">
            📋 Recent Transactions
        </h3>

        @if($recentTransactions->count())

        <table class="w-full">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-2">Date</th>
                    <th class="text-left py-2">Type</th>
                    <th class="text-left py-2">Description</th>
                    <th class="text-right py-2">Amount</th>

                </tr>

            </thead>

            <tbody>

            @foreach($recentTransactions as $transaction)

                <tr class="border-b hover:bg-gray-50">

                    <td class="py-3">

                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}

                    </td>

                    <td>

                        @if($transaction->transaction_type == 'Income')

                            <span class="text-green-600 font-semibold">

                                Income

                            </span>

                        @else

                            <span class="text-red-600 font-semibold">

                                Expense

                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $transaction->description }}

                    </td>

                    <td class="text-right">

                        @if($transaction->transaction_type == 'Income')

                            <span class="text-green-600 font-bold">

                                +RM {{ number_format($transaction->amount,2) }}

                            </span>

                        @else

                            <span class="text-red-600 font-bold">

                                -RM {{ number_format($transaction->amount,2) }}

                            </span>

                        @endif

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

        @else

            <p class="text-gray-500">

                No transaction available.

            </p>

        @endif

    </div>


        <!-- Upcoming Payment -->

    <div class="bg-white rounded-lg shadow border p-6">

        <h3 class="text-xl font-bold mb-4">
            💳 Upcoming Payment Reminder
        </h3>

        @if($upcomingDebts->count())

        <table class="w-full">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-2">Debt</th>
                    <th class="text-right py-2">Remaining</th>
                    <th class="text-center py-2">Due Date</th>

                </tr>

            </thead>

            <tbody>

            @foreach($upcomingDebts as $debt)

                <tr class="border-b hover:bg-gray-50">

                    <td class="py-3">

                        {{ $debt->debt_name }}

                    </td>

                    <td class="text-right text-red-600 font-bold">

                        RM {{ number_format($debt->remaining_balance,2) }}

                    </td>

                    <td class="text-center">

                        {{ \Carbon\Carbon::parse($debt->due_date)->format('d/m/Y') }}

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

        @else

            <p class="text-gray-500">

                No upcoming payment.

            </p>

        @endif

    </div>

</div>

<!-- Income vs Expense -->

<div class="bg-white rounded-lg shadow border p-6 mt-8">

    <h3 class="text-xl font-bold mb-4">

        📈 Income vs Expense

    </h3>

     <canvas id="financeChart" height="120"></canvas>

</div>

<!-- Budget Progress -->

<div class="bg-white rounded-lg shadow border p-6 mt-8">

    <h3 class="text-xl font-bold mb-4">

        📊 Budget Progress

    </h3>

    <div class="space-y-4">

        <div>

            <div class="flex justify-between mb-2">

                <span>Budget Usage</span>

                <span class="font-bold">

                    RM {{ number_format($totalExpense,2) }}
                    /
                    RM {{ number_format($totalBudget,2) }}

                </span>

            </div>

            @php

                $budgetPercent = 0;

                if($totalBudget > 0){

                    $budgetPercent = min(($totalExpense/$totalBudget)*100,100);

                }

            @endphp

            <div class="w-full bg-gray-200 rounded-full h-4">

                <div
                    class="bg-blue-600 h-4 rounded-full"
                    style="width: {{ $budgetPercent }}%">

                </div>

            </div>

            <div class="text-right mt-2 text-sm text-gray-500">

                {{ number_format($budgetPercent,1) }}%

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('financeChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: @json($chartLabels),

        datasets: [{

            label: 'Amount (RM)',

            data: @json($chartData),

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: false

            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>

<div class="bg-white rounded-lg shadow border p-6 mt-8">

    <h3 class="text-xl font-bold mb-4">
        🎯 Saving Goals
    </h3>

    @if($savingGoals->count())

        @foreach($savingGoals as $saving)

            @php
                $progress = $saving->target_amount > 0
                    ? ($saving->current_amount / $saving->target_amount) * 100
                    : 0;
            @endphp

            <div class="mb-6">

                <div class="flex justify-between mb-2">

                    <span class="font-semibold">
                        {{ $saving->saving_name }}
                    </span>

                    <span>
                        {{ number_format($progress,1) }}%
                    </span>

                </div>

                <div class="w-full bg-gray-200 rounded-full h-4">

                    <div
                        class="bg-green-600 h-4 rounded-full"
                        style="width: {{ min($progress,100) }}%">
                    </div>

                </div>

                <div class="text-sm text-gray-500 mt-2">

                    RM {{ number_format($saving->current_amount,2) }}

                    /

                    RM {{ number_format($saving->target_amount,2) }}

                </div>

            </div>

        @endforeach

    @else

        <p class="text-gray-500">

            No saving goal available.

        </p>

    @endif

</div>


@endsection