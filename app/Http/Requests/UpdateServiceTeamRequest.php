<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'leader_employee_id' => ['nullable', 'integer', Rule::exists('employees', 'id')->where('user_id', $this->user()->id)],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', Rule::exists('employees', 'id')->where('user_id', $this->user()->id)],
        ];
    }
}
