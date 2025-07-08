<?php

namespace Modules\Authentication\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:70',
            'email' => [
                'required',
                'email',
                'string',
                Rule::unique('clients')->where(function ($query) {
                    return $query->where('is_verified', 1);
                }),
            ],
            'phone' => [
                'string',
                Rule::unique('clients')->where(function ($query) {
                    return $query->where('is_verified', 1);
                }),
            ],
            'password' => 'required|string|confirmed|min:6'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
