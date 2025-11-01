@extends('layouts.app')

@section('content')
<div class="p-6 max-w-2xl mx-auto bg-gray-900 rounded-2xl">
    <h1 class="text-2xl font-bold text-white mb-6">Edit Expense</h1>

    <form action="{{ route('expenses.update', $expense->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="text-gray-300">Type</label>
            <input type="text" name="type" value="{{ old('type', $expense->type) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('type') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Name</label>
            <input type="text" name="name" value="{{ old('name', $expense->name) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('name') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Amount</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('amount') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Added By</label>
            <input type="text" name="added_by" value="{{ old('added_by', $expense->added_by) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('added_by') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Date</label>
            <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('expense_date') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-4">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-2 rounded-lg transition-colors duration-200">
                Update
            </button>

            <a href="{{ route('expenses.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition-colors duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
