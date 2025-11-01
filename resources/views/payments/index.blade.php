@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-white">
            Manage <span class="text-green-500">Payments</span>
        </h1>
        <div class="flex items-center gap-3">
            {{-- Generate Monthly Payments --}}
            <form action="{{ route('payments.generateMonthly') }}" method="POST" onsubmit="return confirm('Are you sure you want to generate monthly payments for all members?')">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    + Generate Monthly Payments
                </button>
            </form>

            {{-- Back Button --}}
            <a href="{{ route('members.getAll') }}" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                ← Back to Members
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-4 mb-6">
        <div>
            <label class="text-gray-300 block text-sm mb-1">Type</label>
            <select name="type" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                <option value="">All</option>
                <option value="admission" {{ request('type') == 'admission' ? 'selected' : '' }}>Admission</option>
                <option value="monthly" {{ request('type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
            </select>
        </div>

        <div>
            <label class="text-gray-300 block text-sm mb-1">Status</label>
            <select name="status" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                <option value="">All</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
            </select>
        </div>

        <div class="flex-grow">
            <label class="text-gray-300 block text-sm mb-1">Search Member</label>
            <input type="text" name="search" placeholder="Enter name or phone"
                   value="{{ request('search') }}" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2" />
        </div>

        <div class="flex items-end">
            <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Filter
            </button>
        </div>
    </form>

    {{-- Payments Table --}}
    <div class="bg-gray-900 rounded-2xl p-6 shadow-lg">
        <h2 class="text-xl font-semibold text-white mb-4">All Payments</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-300">
                <thead class="bg-gray-800 text-gray-400">
                    <tr>
                        <th class="text-left py-3 px-4">Member</th>
                        <th class="text-left py-3 px-4">Type</th>
                        <th class="text-left py-3 px-4">Amount</th>
                        <th class="text-left py-3 px-4">Status</th>
                        <th class="text-left py-3 px-4">Month</th>
                        <th class="text-left py-3 px-4">Date</th>
                        <th class="text-left py-3 px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                            <td class="py-3 px-4">{{ $payment->member->name }}</td>
                            <td class="py-3 px-4 capitalize">{{ $payment->type }}</td>
                            <td class="py-3 px-4">{{ number_format($payment->amount) }} PKR</td>
                            <td class="py-3 px-4 {{ $payment->status === 'paid' ? 'text-green-400' : 'text-red-400' }}">
                                {{ ucfirst($payment->status) }}
                            </td>
                            <td class="py-3 px-4">
                                {{ $payment->created_at->format('M Y') }}
                            </td>
                            <td class="py-3 px-4">
                                {{ $payment->payment_date ? $payment->payment_date->format('d M Y') : '-' }}
                            </td>
                            <td class="py-3 px-4">
                                @if ($payment->status === 'unpaid')
                                    <form action="{{ route('payments.markAsPaid', $payment->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                            Mark Paid
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500">✓ Paid</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-400">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $payments->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
