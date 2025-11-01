<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Carbon\Carbon;

class MemberPaymentController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = MemberPayment::with('member');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('search')) {
                $query->whereHas('member', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('phone', 'like', '%' . $request->search . '%');
                });
            }

            $payments = $query->latest()->paginate(10);

            return view('payments.index', compact('payments'));
        } catch (Exception $e) {
            Log::error('Error fetching payments: ' . $e->getMessage());
            return back()->with('error', 'Unable to fetch payments. Please try again later.');
        }
    }

    public function markAsPaid($id)
    {
        $payment = MemberPayment::findOrFail($id);
        $member = $payment->member;

        // Try to find current month's payment
        $currentMonthPayment = MemberPayment::where('member_id', $member->id)
            ->where('type', 'monthly')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->first();

        if (!$currentMonthPayment) {
            // Create new monthly record
            MemberPayment::create([
                'member_id' => $member->id,
                'amount' => 1000,
                'status' => 'paid',
                'type' => 'monthly',
                'payment_date' => now(),
            ]);
        } else {
            // Update the existing record for this month
            $currentMonthPayment->update([
                'status' => 'paid',
                'ammount' => 1000,
                'payment_date' => now(), // ✅ add this
            ]);
        }

        return back()->with('success', 'Payment marked as paid.');
    }




    /**
     * Generate monthly payment entries for all active members.
     */
    public function generateMonthlyPayments()
    {
        try {
            $now = Carbon::now();
            $month = $now->format('Y-m'); // Example: 2025-11

            DB::transaction(function () use ($month) {
                $members = Member::all();

                foreach ($members as $member) {
                    // Check if this member already has a monthly payment for this month
                    $alreadyExists = MemberPayment::where('member_id', $member->id)
                        ->where('type', 'monthly')
                        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])
                        ->exists();

                    if (!$alreadyExists) {
                        MemberPayment::create([
                            'member_id' => $member->id,
                            'type' => 'monthly',
                            'amount' =>1000,
                            'status' => 'unpaid',
                        ]);
                    }
                }
            });

            return back()->with('success', 'Monthly payments generated successfully for all existing members.');
        } catch (Exception $e) {
            Log::error('Error generating monthly payments: ' . $e->getMessage());
            return back()->with('error', 'Failed to generate monthly payments.');
        }
    }
}
