<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if($this->id){
            return [
                 'email' => 'nullable|email|unique:users,email,'.@$this->id,
                 'phone' => 'required|digits:10',
                 'name' => 'required',
                 // 'aadhar_number' => 'required|digits:12|unique:users,aadhar_number,'.@$this->id,
                 // 'aadhar_image_front' => 'required',
                 // 'aadhar_image_back' => 'required',
                 // 'driving_license_image' => 'required',
                 // 'driving_license_number' => 'required',
                 // 'profile_image' => 'required',
                 // 'emergency_contact' => 'required',

            ];
        }else{
            return [
                 'email' => 'nullable|email|unique:users',
                 'phone' => 'required|digits:10',
                 'name' => 'required',
                 // 'aadhar_number' => 'required|digits:12',
                 // 'aadhar_image_front' => 'required',
                 // 'aadhar_image_back' => 'required',
                 // 'driving_license_image' => 'required',
                 // 'driving_license_number' => 'required',
                 // 'profile_image' => 'required',
                 // 'emergency_contact' => 'required',

            ];
        }
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            //
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            //
        ];
    }
}
