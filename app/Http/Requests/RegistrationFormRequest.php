<?php

namespace App\Http\Requests;


class RegistrationFormRequest extends Request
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
        return [
            'referrer_id' => 'required|exists:users,ref_id',
            'fullname' => 'required',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|min:9',
            'team_id' => 'required',
            'gender' => 'required',
            'national_id' => 'required|min:10',
            'heir_name' => 'required',
            'heir_relationship' => 'required',
            'password' => 'required|confirmed',
//            'g-recaptcha-response' => 'required|recaptcha'
        ];
    }
}
