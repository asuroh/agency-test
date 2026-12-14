<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $courier = $this->route('courier');
        $courierId = is_object($courier) ? $courier->id : $courier;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('couriers', 'phone')->ignore($courierId)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('couriers', 'email')->ignore($courierId)],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'vehicle_type' => ['sometimes', 'string', 'in:motor,mobil,van'],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
