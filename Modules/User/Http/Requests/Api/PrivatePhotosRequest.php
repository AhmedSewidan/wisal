<?php

namespace Modules\User\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Modules\User\Entities\Client;

class PrivatePhotosRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $isMale = request()->user()->profile->gender == 'male';
        
        return [
            'photos' => 'array' . ($isMale ? '|required|min:' . Client::MIN_PRIVATE_PHOTOS : ''),
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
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
