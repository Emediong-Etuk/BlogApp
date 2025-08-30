<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

class ValidateTokenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function getCachedToken():int
    {
        return Cache::get("PASSWORD_RESET_TOKEN_$this->email");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'email'=>['required','string','email'],
            'token'=>['int',function($attr, $val, $fail){
                if(intval($val)!==$this->getCachedToken()){
                    $fail('Invalid token');
                }
            }],
            'password'=>['required','string',Password::defaults(),'confirmed']
        ];
    }
}
