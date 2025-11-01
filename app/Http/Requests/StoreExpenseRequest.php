<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // adjust if you want auth-based restrictions
    }

    public function rules(): array
    {
        return [
            'type'         => 'required|string|max:255',
            'name'         => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'added_by'     => 'nullable|string|max:255',
            'expense_date' => 'nullable|date',
        ];
    }
}
