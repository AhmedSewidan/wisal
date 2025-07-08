<?php

namespace Modules\Catalog\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Catalog\Enums\ClientRequestStatus;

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

                return [
                    'receiver_id' => 'required|exists:clients,id'
                ];

            //handle updates
            case 'put':
            case 'PUT':
                $statusEnum = ClientRequestStatus::class;

                $statusesString = implode(
                    ',',
                    array_map(
                        fn($status) => $statusEnum::toTitle($status),
                        $statusEnum::availableActionsForUpdate
                    )
                );
                
                return [
                    'status' => 'required|string|in:' . $statusesString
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
