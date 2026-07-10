@extends('layouts.sfms')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h2 class="text-3xl font-bold">
            Budget Management
        </h2>

        <p class="text-gray-500">
            Manage your monthly budgets.
        </p>
    </div>

    <a href="{{ route('budgets.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Budget

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-6">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-lg shadow border">

<table class="w-full">

<thead class="bg-gray-100">

<tr>

<th>Category</th>
<th>Budget</th>
<th>Used</th>
<th>Remaining</th>
<th>Progress</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@forelse($budgets as $budget)

<tr class="border-b hover:bg-gray-50">

<td class="p-4">

{{ $budget->category }}

</td>

<td class="p-4 text-right font-bold text-blue-600">

RM {{ number_format($budget->budget_amount,2) }}

<td class="p-4 text-right">

RM {{ number_format($budget->used,2) }}

</td>

<td class="p-4 text-right">

RM {{ number_format($budget->remaining,2) }}

</td>

<td class="p-4">

<div class="w-40 bg-gray-200 rounded-full">

    <div
        class="bg-blue-600 text-white text-xs text-center rounded-full"
        style="width: {{ min($budget->percentage,100) }}%;">

        {{ $budget->percentage }}%

    </div>

</div>

</td>

<td class="p-4 text-center">

<a href="{{ route('budgets.edit',$budget) }}"
   class="text-blue-600 hover:underline">

Edit

</a>

|

<form action="{{ route('budgets.destroy',$budget) }}"
      method="POST"
      class="inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete this budget?')"
class="text-red-600 hover:underline">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5"
class="text-center p-8 text-gray-500">

No Budget Found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection