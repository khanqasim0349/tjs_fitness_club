@extends('layouts.app')

@section('title', 'All Expenses')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-4xl font-bold text-white mb-2">📊 All Expenses</h1>
                <p class="text-gray-400">Manage and track your expenses</p>
            </div>
            <a href="{{ route('expenses.create') }}"
                class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg hover:shadow-green-500/30 transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Expense
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div
                class="bg-green-500/10 border border-green-500 text-green-400 px-6 py-4 rounded-lg mb-6 flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <strong>{{ session('success') }}</strong>
                </div>
                <button type="button" class="text-green-400 hover:text-green-300" onclick="this.parentElement.remove()">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Expenses -->
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-500/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white">{{ $expenses->count() }}</h3>
                        <p class="text-gray-400">Total Expenses</p>
                    </div>
                </div>
            </div>

            <!-- Total Amount -->
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white">Rs. {{ number_format($expenses->sum('amount'), 2) }}</h3>
                        <p class="text-gray-400">Total Amount</p>
                    </div>
                </div>
            </div>

            <!-- Expense Types -->
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-500/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white">{{ $expenses->groupBy('type')->count() }}</h3>
                        <p class="text-gray-400">Expense Types</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expense Records -->
        <div
            class="bg-gradient-to-br from-gray-900 to-black rounded-2xl shadow-2xl overflow-hidden border border-gray-800 hover:border-gray-700 transition-all duration-300">
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 flex justify-between items-center">
                <h3 class="text-2xl font-bold text-white">Expense Records</h3>
                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $expenses->count() }} records
                </span>
            </div>

            <div class="p-0">
                @if ($expenses->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-800 border-b border-gray-700">
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Type</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Name</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Amount</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Added By</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach ($expenses as $expense)
                                    <tr class="hover:bg-gray-800/50 transition-colors duration-200">
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-gray-700 text-gray-300 px-3 py-1 rounded-full text-sm font-medium">
                                                {{ $expense->type }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-white font-semibold">{{ $expense->name }}</td>
                                        <td class="px-6 py-4 text-red-400 font-bold">Rs.
                                            {{ number_format($expense->amount, 2) }}</td>
                                        <td class="px-6 py-4 text-gray-400">
                                            @if ($expense->added_by)
                                                {{ $expense->added_by }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-400">
                                            {{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <button type="button"
                                                    onclick="openModal('viewExpenseModal{{ $expense->id }}')"
                                                    class="bg-gray-700 hover:bg-gray-600 text-gray-300 p-2 rounded-lg transition-colors duration-200">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                                <a href="#"
                                                    class="bg-gray-700 hover:bg-gray-600 text-gray-300 p-2 rounded-lg transition-colors duration-200">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h4 class="text-gray-400 text-xl mb-2">No expenses found</h4>
                        <p class="text-gray-500 mb-6">Start tracking your expenses by adding your first one.</p>
                        <a href="{{ route('expenses.create') }}"
                            class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg hover:shadow-green-500/30 transform hover:-translate-y-0.5 transition-all duration-200 inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add Your First Expense
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- View Expense Modals -->
    @foreach ($expenses as $expense)
        <div id="viewExpenseModal{{ $expense->id }}"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 w-full max-w-md border border-gray-800">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-white">Expense Details</h3>
                    <button type="button" onclick="closeModal('viewExpenseModal{{ $expense->id }}')"
                        class="text-gray-400 hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-400 font-semibold">Type:</span>
                        <span class="text-white">{{ $expense->type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 font-semibold">Name:</span>
                        <span class="text-white">{{ $expense->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 font-semibold">Amount:</span>
                        <span class="text-red-400 font-bold">Rs. {{ number_format($expense->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 font-semibold">Added By:</span>
                        <span class="text-white">{{ $expense->added_by ?: 'Not specified' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 font-semibold">Date:</span>
                        <span
                            class="text-white">{{ \Carbon\Carbon::parse($expense->expense_date)->format('F d, Y') }}</span>
                    </div>
                </div>
                <div class="flex justify-end mt-6 gap-4">
                    <!-- Edit Button -->
                    <a href="{{ route('expenses.edit', $expense->id) }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg transition-colors duration-200">
                        Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this expense?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg transition-colors duration-200">
                            Delete
                        </button>
                    </form>

                    <!-- Close Button -->
                    <button type="button" onclick="closeModal('viewExpenseModal{{ $expense->id }}')"
                        class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition-colors duration-200">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                event.target.classList.add('hidden');
            }
        });
    </script>
@endsection
