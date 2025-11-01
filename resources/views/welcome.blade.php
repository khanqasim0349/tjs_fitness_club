@extends('layouts.app')

@section('content')
    <div class="p-6 space-y-8">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-white">Manage your <span class="text-green-500">Fitness</span> business
            </h1>
            <a href="{{ route('members.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                + New Member
            </a>
        </div>

        {{-- Summary Cards with Analytics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Income Card --}}
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Income</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            Rs. {{ number_format($analytics['financials']['total_income'] ?? 0, 2) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-green-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-3">
                    @php
                        $incomePercent = $analytics['payments']['income_growth_percent'] ?? 0;
                        $incomeColor = $incomePercent >= 0 ? 'text-green-400' : 'text-red-400';
                        $incomeSign = $incomePercent >= 0 ? '+' : '';
                    @endphp
                    <span
                        class="{{ $incomeColor }} text-sm font-semibold">{{ $incomeSign }}{{ round($incomePercent, 2) }}%</span>
                    <span class="text-gray-400 text-sm ml-2">from last month</span>
                </div>
            </div>

            {{-- Expense Card --}}
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Expenses</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            Rs. {{ number_format($analytics['expenses']['total_expenses'] ?? 0, 2) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-3">
                    @php
                        $expPercent = $analytics['expenses']['expenses_growth_percent'] ?? 0;
                        $expColor = $expPercent >= 0 ? 'text-red-400' : 'text-green-400'; // increase in expenses = bad
                        $expSign = $expPercent >= 0 ? '+' : '';
                    @endphp
                    <span
                        class="{{ $expColor }} text-sm font-semibold">{{ $expSign }}{{ round($expPercent, 2) }}%</span>
                    <span class="text-gray-400 text-sm ml-2">from last month</span>
                </div>
            </div>

            {{-- Net Profit Card --}}
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Net Profit</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            Rs. {{ number_format($analytics['financials']['net_income'] ?? 0, 2) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-3">
                    @php
                        $netPercent = $analytics['financials']['net_growth_percent'] ?? 0;
                        $netColor = $netPercent >= 0 ? 'text-green-400' : 'text-red-400';
                        $netSign = $netPercent >= 0 ? '+' : '';
                    @endphp
                    <span
                        class="{{ $netColor }} text-sm font-semibold">{{ $netSign }}{{ round($netPercent, 2) }}%</span>
                    <span class="text-gray-400 text-sm ml-2">from last month</span>
                </div>
            </div>

            {{-- Total Customers Card --}}
            <div
                class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Customers</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            {{ $analytics['members']['total'] ?? ($summary['total'] ?? 0) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-purple-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-3">
                    @php
                        $memberPercent = $analytics['members']['growth_percent'] ?? 0;
                        $memberColor = $memberPercent >= 0 ? 'text-green-400' : 'text-red-400';
                        $memberSign = $memberPercent >= 0 ? '+' : '';
                    @endphp
                    <span
                        class="{{ $memberColor }} text-sm font-semibold">{{ $memberSign }}{{ round($memberPercent, 2) }}%</span>
                    <span class="text-gray-400 text-sm ml-2">from last month</span>
                </div>
            </div>
        </div>


        {{-- Additional Stats Row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Paid Customers -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Paid Customers</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            @if (isset($analytics['payments']['paid_count']))
                                {{ $analytics['payments']['paid_count'] }}
                            @else
                                {{ $summary['paid'] ?? 0 }}
                            @endif
                        </h3>
                    </div>
                    <div class="w-10 h-10 bg-green-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Unpaid Customers -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Unpaid Customers</p>
                        <h3 class="text-2xl font-bold text-white mt-1">
                            @if (isset($analytics['payments']['unpaid_count']))
                                {{ $analytics['payments']['unpaid_count'] }}
                            @else
                                {{ $summary['unpaid'] ?? 0 }}
                            @endif
                        </h3>
                    </div>
                    <div class="w-10 h-10 bg-red-500/10 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rest of your existing customer table code remains the same --}}
        {{-- Filters + Customer Table --}}
        <div class="bg-gray-900 rounded-2xl p-6">
            <h2 class="text-xl font-semibold text-white mb-4">Customer Overview</h2>

            {{-- Filters --}}
            <form method="GET" action="{{ route('members.getAll') }}" class="flex flex-wrap gap-4 mb-6">
                <div>
                    <label class="text-gray-300 block text-sm mb-1">Status</label>
                    <select name="status" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                        <option value="">All</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div>
                    <label class="text-gray-300 block text-sm mb-1">Payment Status</label>
                    <select name="payment_status" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                        <option value="">All</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid
                        </option>

                    </select>
                </div>

                <div class="flex-grow">
                    <label class="text-gray-300 block text-sm mb-1">Search</label>
                    <input type="text" name="search" placeholder="Search by name or phone"
                        value="{{ request('search') }}" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2" />
                </div>

                <div>
                    <label class="text-gray-300 block text-sm mb-1">Date Filter</label>
                    <select name="date_filter" id="date_filter" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                        <option value="">All</option>
                        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="yesterday" {{ request('date_filter') == 'yesterday' ? 'selected' : '' }}>Yesterday
                        </option>
                        <option value="last_week" {{ request('date_filter') == 'last_week' ? 'selected' : '' }}>Last Week
                        </option>
                        <option value="last_15_days" {{ request('date_filter') == 'last_15_days' ? 'selected' : '' }}>Last
                            15 Days</option>
                        <option value="last_month" {{ request('date_filter') == 'last_month' ? 'selected' : '' }}>Last
                            Month</option>
                        <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>By Month</option>
                        <option value="custom" {{ request('date_filter') == 'custom' ? 'selected' : '' }}>Custom Range
                        </option>
                    </select>
                </div>

                <div id="month_filter" class="hidden">
                    <label class="text-gray-300 block text-sm mb-1">Select Month</label>
                    <select name="month" class="bg-gray-800 text-white rounded-lg px-3 py-2">
                        <option value="">Select</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="custom_date" class="hidden flex gap-2">
                    <div>
                        <label class="text-gray-300 block text-sm mb-1">From</label>
                        <input type="date" name="custom_start" value="{{ request('custom_start') }}"
                            class="bg-gray-800 text-white rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="text-gray-300 block text-sm mb-1">To</label>
                        <input type="date" name="custom_end" value="{{ request('custom_end') }}"
                            class="bg-gray-800 text-white rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="flex items-end">
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Filter</button>
                </div>

            </form>

            {{-- Customer Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-300">
                    <thead class="bg-gray-800 text-gray-400">
                        <tr>
                            <th class="text-left py-3 px-4">Name</th>
                            <th class="text-left py-3 px-4">Phone</th>
                            <th class="text-left py-3 px-4">Address</th>
                            <th class="text-left py-3 px-4">Status</th>
                            <th class="text-left py-3 px-4">Payment Status</th>
                            <th class="text-left py-3 px-4">Actions</th>
                            <th class="text-left py-3 px-4">Created At</th> <!-- New Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr class="border-b border-gray-700">
                                <td class="py-3 px-4">{{ $member->name }}</td>
                                <td class="py-3 px-4">{{ $member->phone }}</td>
                                <td class="py-3 px-4">{{ $member->address ?? 'N/A' }}</td>
                                <td
                                    class="py-3 px-4 {{ $member->status === 'active' ? 'text-green-400' : 'text-red-400' }}">
                                    {{ ucfirst($member->status) }}
                                </td>
                                <td
                                    class="py-3 px-4 {{ $member->payment_status === 'paid' ? 'text-green-500' : 'text-red-500' }}">
                                    {{ ucfirst($member->payment_status) }}
                                </td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('members.edit', $member->id) }}"
                                        class="text-blue-400 hover:underline">Edit</a>
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline">Delete</button>
                                    </form>
                                </td>

                                <td class="py-3 px-4">{{ $member->created_at->format('d M, Y') }}</td> <!-- New Data -->
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-400">No members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $members->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dateFilter = document.getElementById('date_filter');
        const monthFilter = document.getElementById('month_filter');
        const customDate = document.getElementById('custom_date');

        function toggleFilters() {
            monthFilter.classList.add('hidden');
            customDate.classList.add('hidden');

            if (dateFilter.value === 'month') {
                monthFilter.classList.remove('hidden');
            } else if (dateFilter.value === 'custom') {
                customDate.classList.remove('hidden');
            }
        }

        dateFilter.addEventListener('change', toggleFilters);
        toggleFilters(); // ensures correct visibility on page load
    });
</script>
