<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
      $this->merge([
        'status' => 'active'
      ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nip' => 'required|unique:employees,nip',
            'name' => 'required',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required',
            'birth_date' => 'required|date',
            'unit_id' => 'required|exists:company_structures,id',
            'status' => 'required',
            'level' => 'required|in:Staff,Manager,Senior Staff,Supervisor',
            'workplace' => 'required',
            'address' => 'required',
            'group' => 'required',
            'eselon' => 'required',
            'religion' => 'required',
            'phone_number' => 'required',
            'npwp' => 'required',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
        ];
    }
}
