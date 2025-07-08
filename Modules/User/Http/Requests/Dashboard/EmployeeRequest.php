<?php

namespace Modules\User\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        switch ($this->getMethod())
        {
            // handle creates
            case 'post':
            case 'POST':

                return [
                  'name'            => 'required',
                  'branches'            => 'required|array',
                  'branches.*'            => 'required|exists:branches,id',
                  'mobile'          => 'required|numeric|unique:users,mobile',
                  'email'           => 'required|unique:users,email',
                  'password'        => 'required|min:6|same:confirm_password',
                ];

            //handle updates
            case 'put':
            case 'PUT':
                return [
                    'name'            => 'required',
                    'branches'            => 'required|array',
                    'branches.*'            => 'required|exists:branches,id',
                    'mobile'          => 'required|numeric|unique:users,mobile,'.$this->employee.'',
                    'email'           => 'required|unique:users,email,'.$this->employee.'',
                    'password'        => 'nullable|min:6|same:confirm_password',
                ];
        }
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
