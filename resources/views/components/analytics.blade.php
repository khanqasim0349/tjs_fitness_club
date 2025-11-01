@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8">
    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">📊 Dashboard Analytics</h1>
            <p class="text-gray-400 mt-2">Comprehensive overview of your gym business performance</p>
        </div>
        <div class="text-sm text-gray-400">
            Last updated: {{ now()->format('M d, Y') }}
        </div>
    </div>

    @if(isset($error))
        <div class="bg-red-500/10 border border-red-500 text-red-400 px-6 py-4 rounded-2xl flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            {{ $error }}
        </div>
    @else
    {{-- Key Metrics --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Members -->
        <div class="bg-gradient-to-br from-blue-500/10 to-indigo-600/10 rounded-2xl p-6 border border-blue-500/20 hover:border-blue-500/40 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-400 text-sm font-semibold">Total Members</p>
                    <h3 class="text-3xl font-bold text-white mt-2">{{ $analytics['members']['total'] }}</h3>
                    <div class="flex items-center mt-3">
                        <div class="flex items-center text-green-400 text-sm">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            {{ $analytics['members']['growth_rate_percent'] }}%
                        </div>
                        <span class="text-gray-400 text-sm ml-2">growth rate</span>
                    </div>
                </div>
                <div class="w-14 h-14 bg-blue-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Income -->
        <div class="bg-gradient-to-br from-green-500/10 to-emerald-600/10 rounded-2xl p-6 border border-green-500/20 hover:border-green-500/40 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-400 text-sm font-semibold">Total Income</p>
                    <h3 class="text-3xl font-bold text-white mt-2">Rs. {{ number_format($analytics['financials']['total_income'], 2) }}</h3>
                    <div class="flex items-center mt-3">
                        <div class="text-gray-400 text-sm">
                            From {{ $analytics['payments']['paid_count'] }} payments
                        </div>
                    </div>
                </div>
                <div class="w-14 h-14 bg-green-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Net Income -->
        <div class="bg-gradient-to-br from-purple-500/10 to-pink-600/10 rounded-2xl p-6 border border-purple-500/20 hover:border-purple-500/40 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-400 text-sm font-semibold">Net Income</p>
                    <h3 class="text-3xl font-bold mt-2 {{ $analytics['financials']['net_income'] >= 0 ? 'text-green-400' : 'text-red-400' }}">
                        Rs. {{ number_format($analytics['financials']['net_income'], 2) }}
                    </h3>
                    <div class="flex items-center mt-3">
                        @if($analytics['financials']['net_income'] >= 0)
                            <div class="flex items-center text-green-400 text-sm">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Profitable
                            </div>
                        @else
                            <div class="flex items-center text-red-400 text-sm">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Loss
                            </div>
                        @endif
                    </div>
                </div>
                <div class="w-14 h-14 bg-purple-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Analytics --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Members Analytics -->
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <div class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    Members Overview
                </h2>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Active Members</span>
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                        <span class="text-white font-semibold">{{ $analytics['members']['active'] }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Inactive Members</span>
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                        <span class="text-white font-semibold">{{ $analytics['members']['inactive'] }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">New This Month</span>
                    <span class="text-blue-400 font-semibold">{{ $analytics['members']['new_this_month'] }}</span>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Last Month</span>
                    <span class="text-yellow-400 font-semibold">{{ $analytics['members']['new_last_month'] }}</span>
                </div>
            </div>
        </div>

        <!-- Financial Analytics -->
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <div class="w-8 h-8 bg-pink-500/20 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    Financial Overview
                </h2>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Total Expenses</span>
                    <span class="text-red-400 font-semibold">Rs. {{ number_format($analytics['expenses']['total_expenses'], 2) }}</span>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Pending Amount</span>
                    <span class="text-yellow-400 font-semibold">Rs. {{ number_format($analytics['payments']['pending_amount'], 2) }}</span>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Admission Fees</span>
                    <span class="text-green-400 font-semibold">Rs. {{ number_format($analytics['payments']['admission_fees_total'], 2) }}</span>
                </div>

                <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                    <span class="text-gray-300">Monthly Fees</span>
                    <span class="text-blue-400 font-semibold">Rs. {{ number_format($analytics['payments']['monthly_fees_total'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Status --}}
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl p-6 border border-gray-800 hover:border-gray-700 transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-white flex items-center">
                <div class="w-8 h-8 bg-yellow-500/20 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                Payment Status
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-500/20 rounded-full mb-3">
                    <span class="text-2xl font-bold text-green-400">{{ $analytics['payments']['paid_count'] }}</span>
                </div>
                <h3 class="text-green-400 font-semibold">Paid Payments</h3>
                <p class="text-gray-400 text-sm mt-1">Successfully processed</p>
            </div>

            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-500/20 rounded-full mb-3">
                    <span class="text-2xl font-bold text-red-400">{{ $analytics['payments']['unpaid_count'] }}</span>
                </div>
                <h3 class="text-red-400 font-semibold">Unpaid Payments</h3>
                <p class="text-gray-400 text-sm mt-1">Pending collection</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
