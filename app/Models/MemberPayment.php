<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'type',
        'amount',
        'status',
        'payment_date',
    ];
    // ✅ Cast payment_date to Carbon automatically
    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
