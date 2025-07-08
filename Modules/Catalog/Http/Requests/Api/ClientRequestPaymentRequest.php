<?php

namespace Modules\Catalog\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequestPaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'request_id' => 'required|exists:client_requests,id',
        ];
    }
}
