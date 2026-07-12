@extends('layouts.sfms')

@section('content')

<div class="mb-6">

    <h2 class="text-3xl font-bold">
        Add Saving Goal
    </h2>

    <p class="text-gray-500">
        Create a new saving target.
    </p>

</div>

<form action="{{ route('savings.store') }}" method="POST">

    @csrf

    <div class="bg-white rounded-lg shadow p-6">

        <div class="grid grid-cols-2 gap-4">

            <div>

                <label class="block mb-2 font-semibold">
                    Saving Name
                </label>

                <input type="text"
                       name="saving_name"
                       value="{{ old('saving_name') }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Target Amount
                </label>

                <input type="number"
                       step="0.01"
                       name="target_amount"
                       value="{{ old('target_amount') }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Current Amount
                </label>

                <input type="number"
                       step="0.01"
                       name="current_amount"
                       value="0"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Target Date
                </label>

                <input type="date"
                       name="target_date"
                       value="{{ old('target_date') }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Active">Active</option>
                    <option value="Completed">Completed</option>

                </select>

            </div>

            <div class="col-span-2">

                <label class="block mb-2 font-semibold">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3"></textarea>

            </div>

        </div>

        <div class="mt-6">

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                Save Saving Goal

            </button>

            <a href="{{ route('savings.index') }}"
               class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </div>

</form>

@endsection