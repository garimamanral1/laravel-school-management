<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Customer;
use Illuminate\Validation\Rule;



class CustomerInputRequest extends FormRequest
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


    public function rules()
    {
        $id = $this->route('customer');
        // Fetch linked user_id if updating
        $customer = $id ? Customer::find($id) : null;
        $userId = $customer ? $customer->user->id : null;
        return [
            'full_name'       => 'required|string|max:255',
            'father_name'     => 'required|string|max:255',
            'mobile_number'   => 'required|numeric|digits:10',
            'email'           => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],  
            'address'         => 'required|string',
            'dob'             => 'required|date',
            'membership_plan' => 'nullable|exists:membership_plans,id', 
            'assigned_center' => 'required|exists:centers,id',
            'password'        => $id 
                ? 'nullable|string|min:8'   // Nullable on update
                : 'required|string|min:8',  // Required on create
            'state'           => 'required|string',
            'district'        => 'required|string',
            'plan_amount'     => 'nullable|numeric|min:0', 
            'plan_interval'   => 'nullable|numeric|min:1', 
        ];
    }

}
