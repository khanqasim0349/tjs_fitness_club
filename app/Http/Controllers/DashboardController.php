<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberPayment;
use App\Models\Expense;
use Illuminate\Support\Facades\Log;
use Exception;

class DashboardController extends Controller
{
    // public function analytics()
    // {
    //     try {
    //         // ✅ Members
    //         $totalMembers   = Member::count();
    //         $activeMembers  = Member::where('status', 'active')->count();
    //         $inactiveMembers = Member::where('status', 'inactive')->count();

    //         // ✅ Payments Summary
    //         $paidPayments   = MemberPayment::where('status', 'paid')->sum('amount');
    //         $unpaidPayments = MemberPayment::where('status', 'unpaid')->sum('amount');
    //         $paidCount      = MemberPayment::where('status', 'paid')->count();
    //         $unpaidCount    = MemberPayment::where('status', 'unpaid')->count();

    //         // ✅ Fee Breakdown based on "type"
    //         $admissionFeesTotal = MemberPayment::where('type', 'admission')->sum('amount');
    //         $monthlyFeesTotal   = MemberPayment::where('type', 'monthly')->sum('amount');

    //         $admissionFeeCount  = MemberPayment::where('type', 'admission')->count();
    //         $monthlyFeeCount    = MemberPayment::where('type', 'monthly')->count();

    //         // ✅ New Members Trend (Current vs Last Month)
    //         $newThisMonth = Member::whereMonth('created_at', now()->month)
    //             ->whereYear('created_at', now()->year)
    //             ->count();

    //         $newLastMonth = Member::whereMonth('created_at', now()->subMonth()->month)
    //             ->whereYear('created_at', now()->subMonth()->year)
    //             ->count();

    //         $growthRate = $newLastMonth > 0
    //             ? (($newThisMonth - $newLastMonth) / $newLastMonth) * 100
    //             : ($newThisMonth > 0 ? 100 : 0);

    //         // ✅ Expenses & Financials
    //         $totalExpenses = Expense::sum('amount');
    //         $totalIncome   = $paidPayments;
    //         $netIncome     = $totalIncome - $totalExpenses;

    //         // ✅ Build Analytics Data
    //         $data = [
    //             'members' => [
    //                 'total'               => $totalMembers,
    //                 'active'              => $activeMembers,
    //                 'inactive'            => $inactiveMembers,
    //                 'new_this_month'      => $newThisMonth,
    //                 'new_last_month'      => $newLastMonth,
    //                 'growth_rate_percent' => round($growthRate, 2),
    //             ],
    //             'payments' => [
    //                 'paid_count'          => $paidCount,
    //                 'unpaid_count'        => $unpaidCount,
    //                 'total_paid'          => $paidPayments,
    //                 'pending_amount'      => $unpaidPayments,
    //                 'admission_fees_total' => $admissionFeesTotal,
    //                 'monthly_fees_total'  => $monthlyFeesTotal,
    //                 'admission_fee_count' => $admissionFeeCount,
    //                 'monthly_fee_count'   => $monthlyFeeCount,
    //             ],
    //             'expenses' => [
    //                 'total_expenses' => $totalExpenses,
    //             ],
    //             'financials' => [
    //                 'total_income' => $totalIncome,
    //                 'net_income'   => $netIncome,
    //             ],
    //         ];

    //         return $data;
    //     } catch (\Exception $e) {
    //         Log::error('Error fetching dashboard analytics: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return null;
    //     }
    // }

    public function analytics()
    {
        try {
            // ✅ Members
            $totalMembers   = Member::count();
            $activeMembers  = Member::where('status', 'active')->count();
            $inactiveMembers = Member::where('status', 'inactive')->count();

            // New members this month vs last month
            $newThisMonth = Member::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            $newLastMonth = Member::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count();

            $memberGrowthRate = $newLastMonth > 0
                ? (($newThisMonth - $newLastMonth) / $newLastMonth) * 100
                : ($newThisMonth > 0 ? 100 : 0);

            // ✅ Payments
            $paidPayments   = MemberPayment::where('status', 'paid')->sum('amount');
            $unpaidPayments = MemberPayment::where('status', 'unpaid')->sum('amount');
            $paidCount      = MemberPayment::where('status', 'paid')->count();
            $unpaidCount    = MemberPayment::where('status', 'unpaid')->count();

            // Fee Breakdown
            $admissionFeesTotal = MemberPayment::where('type', 'admission')->sum('amount');
            $monthlyFeesTotal   = MemberPayment::where('type', 'monthly')->sum('amount');

            $admissionFeeCount  = MemberPayment::where('type', 'admission')->count();
            $monthlyFeeCount    = MemberPayment::where('type', 'monthly')->count();

            // ✅ Expenses
            $totalExpenses = Expense::sum('amount');
            $totalExpensesLastMonth = Expense::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->sum('amount');

            $expensesGrowthRate = $totalExpensesLastMonth > 0
                ? (($totalExpenses - $totalExpensesLastMonth) / $totalExpensesLastMonth) * 100
                : ($totalExpenses > 0 ? 100 : 0);

            // ✅ Net Income
            $netIncome = $paidPayments - $totalExpenses;
            $netIncomeLastMonth = $paidPayments - $totalExpensesLastMonth;

            $netIncomeGrowthRate = $netIncomeLastMonth != 0
                ? (($netIncome - $netIncomeLastMonth) / abs($netIncomeLastMonth)) * 100
                : ($netIncome != 0 ? 100 : 0);

            // ✅ Build Analytics Data
            $data = [
                'members' => [
                    'total'               => $totalMembers,
                    'active'              => $activeMembers,
                    'inactive'            => $inactiveMembers,
                    'new_this_month'      => $newThisMonth,
                    'new_last_month'      => $newLastMonth,
                    'growth_rate_percent' => round($memberGrowthRate, 2),
                ],
                'payments' => [
                    'paid_count'           => $paidCount,
                    'unpaid_count'         => $unpaidCount,
                    'total_paid'           => $paidPayments,
                    'pending_amount'       => $unpaidPayments,
                    'admission_fees_total' => $admissionFeesTotal,
                    'monthly_fees_total'   => $monthlyFeesTotal,
                    'admission_fee_count'  => $admissionFeeCount,
                    'monthly_fee_count'    => $monthlyFeeCount,
                    'income_growth_percent' => round($memberGrowthRate, 2), // optional, can adjust if you want separate
                ],
                'expenses' => [
                    'total_expenses'       => $totalExpenses,
                    'expenses_growth_percent' => round($expensesGrowthRate, 2),
                ],
                'financials' => [
                    'total_income'         => $paidPayments,
                    'net_income'           => $netIncome,
                    'net_growth_percent'   => round($netIncomeGrowthRate, 2),
                ],
            ];

            return $data;
        } catch (\Exception $e) {
            Log::error('Error fetching dashboard analytics: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }



    public function showAnalyticsPage()
    {
        $analytics = $this->analytics();
        // dd($analytics);

        if (!$analytics) {
            return view('components.analytics', ['error' => 'Failed to load analytics data.']);
        }

        return view('components.analytics', ['analytics' => $analytics]);
    }
}
