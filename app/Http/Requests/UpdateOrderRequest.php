<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_number' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('orders', 'order_number')->where('user_id', $this->user()->id)->ignore($this->order),
            ],
            'customer_id' => ['sometimes', 'integer', Rule::exists('customers', 'id')->where('user_id', $this->user()->id)],
            'status' => ['sometimes', 'in:processing,completed,cancelled'],
            'order_date' => ['sometimes', 'date'],
            'order_by' => ['nullable', 'string', 'max:255'],
            'service_required' => ['boolean'],
            'service_status' => ['sometimes', 'in:not_required,pending,assigned,on_field,completed'],
            'service_team_id' => ['nullable', 'integer', Rule::exists('service_teams', 'id')->where('user_id', $this->user()->id)],
            'handled_by_employee_id' => ['nullable', 'integer', Rule::exists('employees', 'id')->where('user_id', $this->user()->id)],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('user_id', $this->user()->id)],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
