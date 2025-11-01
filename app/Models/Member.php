<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'status',
        'payment_status',
    ];
    public function payments()
    {
        return $this->hasMany(MemberPayment::class);
    }

    public function lastMonthlyPayment()
    {
        return $this->hasOne(MemberPayment::class)
            ->where('type', 'monthly')
            ->latest('created_at');
    }
}
