<?php

namespace Modules\Catalog\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        switch ($this->getMethod()) {
                // handle creates
            case 'post':
            case 'POST':

                return [];

                //handle updates
            case 'put':
            case 'PUT':
                return [
                    'meeting_url' => 'nullable|string',
                    'meeting_date' => 'nullable|date',
                    'meeting_time' => ['nullable', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'], // Corrected regex rule
                    'user_id' => 'nullable|exists:users,id'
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
