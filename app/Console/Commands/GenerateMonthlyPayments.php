<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use App\Models\MemberPayment;
use Carbon\Carbon;

class GenerateMonthlyPayments extends Command
{
    protected $signature = 'payments:generate-monthly';
    protected $description = 'Generate monthly payment records for all active members';

    public function handle()
    {
        $members = Member::where('status', 'active')->get();
        $month = Carbon::now()->format('Y-m'); // Example: 2025-11

        foreach ($members as $member) {
            $exists = MemberPayment::where('member_id', $member->id)
                ->where('type', 'monthly')
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])
                ->exists();

            if (!$exists) {
                MemberPayment::create([
                    'member_id' => $member->id,
                    'amount' => $member->monthly_fee,
                    'status' => 'unpaid',
                    'type' => 'monthly',
                    'payment_date' => now(),
                ]);
            }
        }

        $this->info('Monthly payments generated successfully!');
    }
}
