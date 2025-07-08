<?php

namespace Modules\Catalog\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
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
                    'message' => 'required|string',
                    'photos' => 'sometimes|array',
                    'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
                ];

            //handle updates
            case 'put':
            case 'PUT':
                return [];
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
