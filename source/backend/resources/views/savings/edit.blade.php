@extends('layouts.sfms')

@section('content')

<div class="mb-6">

    <h2 class="text-3xl font-bold">
        Edit Saving Goal
    </h2>

    <p class="text-gray-500">
        Update your saving target.
    </p>

</div>

<form action="{{ route('savings.update', $saving) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-lg shadow p-6">

        <div class="grid grid-cols-2 gap-4">

            <div>

                <label class="block mb-2 font-semibold">
                    Saving Name
                </label>

                <input type="text"
                       name="saving_name"
                       value="{{ old('saving_name', $saving->saving_name) }}"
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
                       value="{{ old('target_amount', $saving->target_amount) }}"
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
                       value="{{ old('current_amount', $saving->current_amount) }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Target Date
                </label>

                <input type="date"
                       name="target_date"
                       value="{{ old('target_date', $saving->target_date) }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Active"
                        {{ $saving->status == 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Completed"
                        {{ $saving->status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>

            </div>

            <div class="col-span-2">

                <label class="block mb-2 font-semibold">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('notes', $saving->notes) }}</textarea>

            </div>

        </div>

        <div class="mt-6">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Update Saving Goal

            </button>

            <a href="{{ route('savings.index') }}"
               class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </div>

</form>

@endsection