<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;



class DriverRequest extends FormRequest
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
            'mobile' => 'required|unique:drivers,mobile,'.$this->id,
            // 'image' => 'required',
            'car_model' => 'required',
            // 'location_lat' => 'required',
            // 'location_lon' => 'required',
            'address' => 'required',
            'password' => 'required_without:id', 
            'car_id' => 'required', 
            'car_category_id' => 'required', 
            'status' => 'required', 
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
            'integer'=>t('Wrong value'),
        ];
    }


    
}
