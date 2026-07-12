@extends('layouts.sfms')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>

        <h2 class="text-3xl font-bold">

            Saving Goals

        </h2>

        <p class="text-gray-500">

            Manage your savings target.

        </p>

    </div>

    <a href="{{ route('savings.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

        + Add Saving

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

<th class="p-4 text-left">Saving Goal</th>

<th class="p-4 text-right">Target</th>

<th class="p-4 text-right">Current</th>

<th class="p-4 text-center">Progress</th>

<th class="p-4 text-center">Status</th>

<th class="p-4 text-center">Action</th>

</tr>

</thead>

<tbody>

@forelse($savings as $saving)

@php

$progress = 0;

if($saving->target_amount > 0){

$progress = ($saving->current_amount/$saving->target_amount)*100;

}

@endphp

<tr class="border-b hover:bg-gray-50">

<td class="p-4">

{{ $saving->saving_name }}

</td>

<td class="p-4 text-right">

RM {{ number_format($saving->target_amount,2) }}

</td>

<td class="p-4 text-right">

RM {{ number_format($saving->current_amount,2) }}

</td>

<td class="p-4">

<div class="w-full bg-gray-200 rounded-full h-3">

<div
class="bg-green-600 h-3 rounded-full"
style="width: {{ min($progress,100) }}%">

</div>

</div>

<div class="text-center text-sm mt-2">

{{ number_format($progress,1) }}%

</div>

</td>

<td class="text-center">

@if($saving->status=='Completed')

<span class="text-green-600 font-bold">

Completed

</span>

@else

<span class="text-yellow-600 font-bold">

Active

</span>

@endif

</td>

<td class="text-center">

<a href="{{ route('savings.edit',$saving) }}"
class="text-blue-600 hover:underline">

Edit

</a>

|

<form
action="{{ route('savings.destroy',$saving) }}"
method="POST"
class="inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete saving goal?')"
class="text-red-600 hover:underline">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6"
class="text-center p-8 text-gray-500">

No Saving Goal Found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection