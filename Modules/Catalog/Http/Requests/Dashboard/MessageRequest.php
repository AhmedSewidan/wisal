<?php

namespace Modules\Catalog\Http\Requests\Dashboard;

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
        switch ($this->getMethod()) {
                // handle creates
            case 'post':
            case 'POST':

                return [];

                //handle updates
            case 'put':
            case 'PUT':
                return [
                    'message' => 'nullable|string',
                    'message_status' => 'required|string|in:in_review,published,private',
                    'reply' => 'nullable|string',
                    'reply_photos' => 'sometimes|array',
                    'reply_photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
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
