<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductStockRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       // Detect if we are updating an existing record
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            // Required only on Store (Creation)
            'product_id'      => $isUpdate ? 'nullable' : 'required|exists:products,id',
            'center_id'       => $isUpdate ? 'nullable' : 'required|exists:centers,id',
            
            // Required for both actions
            'quantity'        => 'required|integer|min:0',
            'low_stock_limit' => 'required|integer|min:1',
        ];
    }
}
