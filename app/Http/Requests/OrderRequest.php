<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;



class OrderRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'required',
            'address_from_id' => 'required',
            // 'address_to_id' => 'required',
            'name'=>'required_if:customer_id,0',
            'mobile'=>'required_if:customer_id,0|unique:customers'.($this->customer_id == 0 ? ",mobile" : ''),
            'address_from'=>'required_if:address_from_id,0',
            'from_title'=>'required_if:address_from_id,0',
            // 'address_to'=>'required_if:address_to_id,0',
            // 'to_title'=>'required_if:address_to_id,0',
            'driver_id' => 'required|exists:drivers,id',
        ];
    }


    public function messages()
    {
        return [
            'required'=>t('This field is required'),
            'required_if'=>t('This field is required'),
            'required_with'=>t('This field is required'),
            'required_without'=>t('This field is required'),
            'exists'=>t('exists already'),
            'unique'=>t('exists already'),

            'integer'=>t('Wrong value'),
        ];
    }


    
}
