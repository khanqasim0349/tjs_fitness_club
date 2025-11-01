<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterMemberRequest;
use App\Http\Requests\StoreMemberRequest;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\MemberPayment;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MemberController extends Controller
{
    public function create()
    {
        return view('members.create');
    }
    public function index()
    {
        return redirect()->route('members.getAll');
    }

    public function store(StoreMemberRequest $request)
    {
        try {
            $member = DB::transaction(function () use ($request) {

                // Step 1: Create the member
                $member = Member::create($request->validated());
                if (! $member) {
                    throw new \Exception('Member creation failed — model returned null.');
                }

                // Step 2: Admission fee logic
                $admissionFeeApplicable = $request->has('admission_fee_applicable');
                $admissionFee = $admissionFeeApplicable ? 500 : 0;

                // Step 3: Create admission payment record (if applicable)
                if ($admissionFeeApplicable) {
                    MemberPayment::create([
                        'member_id'    => $member->id,
                        'type'         => 'admission',
                        'amount'       => $admissionFee,
                        'status'       => $request->payment_status ?? 'unpaid',
                        'payment_date' => now(),
                    ]);
                }

                // Step 4: Create monthly payment record
                MemberPayment::create([
                    'member_id'    => $member->id,
                    'type'         => 'monthly',
                    'amount'       => 1000, // fixed monthly fee
                    'status'       => $request->payment_status ?? 'unpaid',
                    'payment_date' => now(),
                ]);

                return $member;
            });

            return redirect()
                ->route('members.getAll')
                ->with('success', "Member '{$member->name}' added successfully with payment record!");
        } catch (\Exception $e) {
            Log::error('Error adding member: ' . $e->getMessage(), [
                'input' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while adding the member. Please try again.');
        }
    }

    // public function getAll(FilterMemberRequest $request)
    // {
    //     try {
    //         $filters = $request->validated();

    //         $query = Member::query();

    //         // 🔍 Apply filters
    //         if (!empty($filters['search'])) {
    //             $query->where(function ($q) use ($filters) {
    //                 $q->where('name', 'like', '%' . $filters['search'] . '%')
    //                     ->orWhere('phone', 'like', '%' . $filters['search'] . '%');
    //             });
    //         }

    //         if (!empty($filters['payment_status'])) {
    //             $query->where('payment_status', $filters['payment_status']);
    //         }

    //         if (!empty($filters['status'])) {
    //             $query->where('status', $filters['status']);
    //         }

    //         // ✅ Use pagination
    //         $members = DB::transaction(function () use ($query) {
    //             return $query->paginate(10);
    //         });

    //         // Summary data
    //         $summary = [
    //             'total' => Member::count(),
    //             'paid' => Member::where('payment_status', 'paid')->count(),
    //             'unpaid' => Member::where('payment_status', 'unpaid')->count(),
    //         ];

    //         // ✅ Get analytics
    //         $analytics = (new DashboardController)->analytics();

    //         // Pass everything to the view
    //         return view('welcome', compact('members', 'summary', 'analytics'));
    //     } catch (Exception $e) {
    //         Log::error('Error fetching members: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return back()->with('error', 'Unable to fetch members. Please try again later.');
    //     }
    // }

    public function getAll(FilterMemberRequest $request)
    {
        try {
            $filters = $request->validated();
            $query = Member::query();

            // 🔍 Search
            if (!empty($filters['search'])) {
                $query->where(function ($q) use ($filters) {
                    $q->where('name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('phone', 'like', '%' . $filters['search'] . '%');
                });
            }

            // 💳 Payment Status
            if (!empty($filters['payment_status'])) {
                $query->where('payment_status', $filters['payment_status']);
            }

            // 👤 Member Status
            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            // 📅 Date Filters
            if (!empty($filters['date_filter'])) {
                $now = Carbon::now();

                switch ($filters['date_filter']) {
                    case 'today':
                        $query->whereDate('created_at', $now->toDateString());
                        break;

                    case 'yesterday':
                        $query->whereDate('created_at', $now->subDay()->toDateString());
                        break;

                    case 'last_week':
                        $query->whereBetween('created_at', [$now->copy()->subWeek(), Carbon::now()]);
                        break;

                    case 'last_15_days':
                        $query->whereBetween('created_at', [$now->copy()->subDays(15), Carbon::now()]);
                        break;

                    case 'last_month':
                        $query->whereBetween('created_at', [$now->copy()->subMonth(), Carbon::now()]);
                        break;

                    case 'month':
                        if (!empty($filters['month'])) {
                            $query->whereMonth('created_at', $filters['month']);
                        }
                        break;

                    case 'custom':
                        if (!empty($filters['custom_start']) && !empty($filters['custom_end'])) {
                            $query->whereBetween('created_at', [$filters['custom_start'], $filters['custom_end']]);
                        }
                        break;
                }
            }

            // ✅ Pagination
            $members = DB::transaction(fn() => $query->paginate(10));

            // Summary data
            $summary = [
                'total' => Member::count(),
                'paid' => Member::where('payment_status', 'paid')->count(),
                'unpaid' => Member::where('payment_status', 'unpaid')->count(),
            ];

            $analytics = (new DashboardController)->analytics();

            return view('welcome', compact('members', 'summary', 'analytics'));
        } catch (Exception $e) {
            Log::error('Error fetching members: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Unable to fetch members. Please try again later.');
        }
    }
    // Show the edit form
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // Update the member
    public function update(StoreMemberRequest $request, Member $member)
    {
        $member->update($request->validated());

        return redirect()->route('members.getAll')->with('success', 'Member updated successfully.');
    }
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.getAll')->with('success', 'Member deleted successfully.');
    }
}
