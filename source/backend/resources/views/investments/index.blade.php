@extends('layouts.sfms')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>

        <h2 class="text-3xl font-bold">
            Investment Portfolio
        </h2>

        <p class="text-gray-500">
            Manage your investments.
        </p>

    </div>

    <a href="{{ route('investments.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Investment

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

<th class="p-4 text-left">Investment</th>

<th class="p-4 text-left">Type</th>

<th class="p-4 text-right">Purchase</th>

<th class="p-4 text-right">Current</th>

<th class="p-4 text-center">ROI</th>

<th class="p-4 text-center">Status</th>

<th class="p-4 text-center">Action</th>

</tr>

</thead>

<tbody>

@forelse($investments as $investment)

@php

$roi = 0;

if($investment->purchase_amount > 0){

$roi = (($investment->current_value - $investment->purchase_amount)
/ $investment->purchase_amount) * 100;

}

@endphp

<tr class="border-b hover:bg-gray-50">

<td class="p-4">

{{ $investment->investment_name }}

</td>

<td>

{{ $investment->investment_type }}

</td>

<td class="text-right">

RM {{ number_format($investment->purchase_amount,2) }}

</td>

<td class="text-right">

RM {{ number_format($investment->current_value,2) }}

</td>

<td class="text-center">

@if($roi >= 0)

<span class="text-green-600 font-bold">

+{{ number_format($roi,2) }}%

</span>

@else

<span class="text-red-600 font-bold">

{{ number_format($roi,2) }}%

</span>

@endif

</td>

<td class="text-center">

@if($investment->status=='Active')

<span class="text-green-600 font-bold">

Active

</span>

@else

<span class="text-gray-600 font-bold">

Sold

</span>

@endif

</td>

<td class="text-center">

<a href="{{ route('investments.edit',$investment) }}"
class="text-blue-600 hover:underline">

Edit

</a>

|

<form
action="{{ route('investments.destroy',$investment) }}"
method="POST"
class="inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete investment?')"
class="text-red-600 hover:underline">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="7"
class="text-center p-8 text-gray-500">

No Investment Found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection