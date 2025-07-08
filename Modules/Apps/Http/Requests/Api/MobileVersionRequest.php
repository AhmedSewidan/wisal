<?php

namespace Modules\Apps\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class MobileVersionRequest extends FormRequest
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
                    'system'         => 'required|in:android,ios',
                    'version'         => 'required',
                    'production_status'         => 'nullable|in:0,1',
                ];

            //handle updates
            case 'put':
            case 'PUT':
                return [
                    'production_status'         => 'required|in:0,1',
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
