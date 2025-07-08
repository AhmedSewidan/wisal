<?php

namespace Modules\User\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class ClientNotificationRequest extends FormRequest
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
                    'body'  =>  'required',
                    'title' =>  'required',
                ];

            //handle updates
            case 'put':
            case 'PUT':
                return [
                    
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
    public function messages()
    {

        $v = [
            'body.required'           => __('user::dashboard.clients.validation.body.required'),
        ];

        return $v;
    }
}
