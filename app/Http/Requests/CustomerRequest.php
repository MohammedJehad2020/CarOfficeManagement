<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;



class CustomerRequest extends FormRequest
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
            'name' => 'required',
            'mobile' => 'required|unique:customers,mobile,'.$this->id,
            // 'location_lat' => 'required',
            // 'location_lon' => 'required',
            'address' => 'required',
            'city_id' => 'required',
        ];
    }


    public function messages()
    {
        return [
            'required'=>t('This field is required'),
            'required_if'=>t('This field is required'),
            'required_with'=>t('This field is required'),
            'required_without'=>t('This field is required'),
            'exists'=>t('Wrong value'),
            'unique'=>t('This mobile is already exists'),
            'integer'=>t('Wrong value'),
        ];
    }


    
}
