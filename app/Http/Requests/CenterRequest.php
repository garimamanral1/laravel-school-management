<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CenterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Works for both create and update.
     *
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'city'       => 'required|string|max:255',
            'discount'   => 'nullable|numeric|between:0,999.99',
            'commission' => 'nullable|numeric|between:0,999.99',
        ];
    }
}