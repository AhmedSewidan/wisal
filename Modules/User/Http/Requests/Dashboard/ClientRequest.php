<?php

namespace Modules\User\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Settings as Setting;

class ClientRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $phone = str_replace([('+'.request()->phone_code),' '],['',''],request()->phone);
        $this->merge(['phone' => $phone]);

        $response = [];

        switch ($this->getMethod())
        {
            // handle creates
            case 'post':
            case 'POST':

                $response = [
                    'name'            => 'required|string',
                    'phone'          => 'required|numeric|unique:clients,phone',
                    'email' => 'required|unique:clients,email',
                    'length' => 'nullable|min:0',
                    'age' => 'required|min:0',
                    'national_id' => 'nullable|regex:/^[0-9]{14}$/',
                    'state_id' => 'required|exists:states,id',
                    'gender' => 'required|in:male,female',
                ];
                break;
            //handle updates
            case 'put':
            case 'PUT':
                $response = [
                    'name'            => 'required|string',
                    'phone'          => "required|numeric|unique:clients,phone,{$this->client}",
                    'email' => "required|email|unique:clients,email,{$this->client}",
                    'length' => 'nullable|min:0',
                    'age' => 'required|min:0',
                    'national_id' => 'nullable|regex:/^[0-9]{14}$/',
                    'state_id' => 'required|exists:states,id',
                    'gender' => 'required|in:male,female',
                ];
                break;
        }

        return $response;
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
