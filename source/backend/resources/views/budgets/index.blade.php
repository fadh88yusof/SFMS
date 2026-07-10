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
       class="bg-blue-600 text-white px-5 py-3 rounded-lg">

        + Add Budget

    </a>

</div>

<div class="bg-white rounded-lg shadow p-8">

    <p class="text-gray-500 text-center">

        No budget found.

    </p>

</div>

@endsection