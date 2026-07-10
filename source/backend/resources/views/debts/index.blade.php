@extends('layouts.sfms')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h2 class="text-3xl font-bold">
            Debt Management
        </h2>

        <p class="text-gray-500">
            Manage all your debts.
        </p>
    </div>

    <a href="{{ route('debts.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Debt

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-6">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-lg shadow border overflow-x-auto">

<table class="w-full">

<thead class="bg-gray-100">

<tr>

<th class="text-left p-4">Debt</th>

<th class="text-left p-4">Type</th>

<th class="text-right p-4">Total</th>

<th class="text-right p-4">Monthly</th>

<th class="text-right p-4">Remaining</th>

<th class="text-center p-4">Due Date</th>

<th class="text-center p-4">Status</th>

<th class="text-center p-4">Action</th>

</tr>

</thead>

<tbody>

@forelse($debts as $debt)

<tr class="border-b hover:bg-gray-50">

<td class="p-4">
    {{ $debt->debt_name }}
</td>

<td class="p-4">
    {{ $debt->debt_type }}
</td>

<td class="p-4 text-right text-red-600 font-bold">
    RM {{ number_format($debt->total_amount,2) }}
</td>

<td class="p-4 text-right">
    RM {{ number_format($debt->monthly_payment,2) }}
</td>

<td class="p-4 text-right">
    RM {{ number_format($debt->remaining_balance,2) }}
</td>

<td class="p-4 text-center">
    {{ $debt->due_date }}
</td>

<td class="p-4 text-center">

@if($debt->status=='Active')

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
    Active
</span>

@else

<span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
    Closed
</span>

@endif

</td>

<td class="p-4 text-center">

<a href="{{ route('debts.edit',$debt) }}"
   class="text-blue-600 hover:underline">

Edit

</a>

|

<form action="{{ route('debts.destroy',$debt) }}"
      method="POST"
      class="inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete this debt?')"
class="text-red-600 hover:underline">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8"
class="text-center p-8 text-gray-500">

No debt found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection