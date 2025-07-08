<?php

namespace Modules\User\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhoneRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $client = request()->user();
        $isRequired = $client->profile->gender == 'male' ? 'required' : 'nullable';
        return [
            'phone' => [
                $isRequired ,
                'string',
                Rule::unique('clients')->where(function ($query) use($client) {
                    return $query->where('is_verified', 1)->where('id', '!=', $client->id);
                }),
            ],
            'phone_code' => [
                $isRequired,
                'string'
            ],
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
