@extends('layouts.sfms')

@section('content')

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-6">
    {{ session('success') }}
</div>
@endif

<div class="flex justify-between items-center mb-6">

    <div>
       <h2 class="text-3xl font-bold">
    Expense Management
</h2>

        <p class="text-gray-500">
            Manage all your expense records.
        </p>
    </div>

    <a href="{{ route('expenses.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Expense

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

        @forelse($expenses as $expense)

            <tr class="border-b hover:bg-gray-50">

                <td class="px-4 py-3">
                    {{ \Carbon\Carbon::parse($expense->income_date)->format('d/m/Y') }}
                </td>

                <td class="px-4 py-3">
                    {{ $expense->category }}
                </td>

                <td class="px-4 py-3">
                    {{ $expense->description }}
                </td>

                <td class="px-4 py-3 text-right text-green-600 font-bold">
                    RM {{ number_format($expense->amount,2) }}
                </td>

                <td class="px-4 py-3">
                    {{ $expense->payment_method }}
                </td>

                <td class="px-4 py-3 text-center">

                   <a href="{{ route('incomes.edit', $expense->id) }}"
   class="text-blue-600 hover:underline">
    Edit
</a>

                    |

                   <form action="{{ route('incomes.destroy', $expense->id) }}"
      method="POST"
      class="inline"
      onsubmit="return confirm('Are you sure you want to delete this income?')">

    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="text-red-600 hover:underline">

        Delete

    </button>

</form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" class="text-center p-6 text-gray-500">
                    No income record found.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection