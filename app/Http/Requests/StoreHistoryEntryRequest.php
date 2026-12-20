<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHistoryEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', Rule::exists('orders', 'id')->where('user_id', $this->user()->id)],
            'customer_id' => ['required', 'integer', Rule::exists('customers', 'id')->where('user_id', $this->user()->id)],
            'service_team_id' => ['nullable', 'integer', Rule::exists('service_teams', 'id')->where('user_id', $this->user()->id)],
            'handled_by_employee_id' => ['nullable', 'integer', Rule::exists('employees', 'id')->where('user_id', $this->user()->id)],
            'service_date' => ['required', 'date'],
            'address' => ['required', 'string'],
            'customer_name' => ['required', 'string', 'max:255'],
            'order_number' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
