<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // authorize all users (adjust if needed)
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'payment_status' => 'nullable|in:paid,unpaid',
            'status' => 'nullable|in:active,inactive',
            'page' => 'nullable|integer|min:1',
            'date_filter' => 'nullable|string|in:today,yesterday,last_week,last_15_days,last_month,custom,month',
            'month' => 'nullable|integer|min:1|max:12',
            'custom_start' => 'nullable|date',
            'custom_end' => 'nullable|date|after_or_equal:custom_start',
        ];
    }
}
