<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    $employeeId = $this->route('employee')?->id;

    return [
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'company_id' => 'required|exists:companies,id',
        'email'      => 'nullable|email|unique:employees,email,' . $employeeId,
        'phone'      => 'nullable|string|max:20',
    ];
}
public function messages()
{
    return [

        'email.unique' => 'This employee already exists and cannot belong to another company.',

        'company_id.required' => 'Please select a company.'

    ];
}
}
