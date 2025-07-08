<?php

namespace Modules\Catalog\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class MeetingTransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'client_request_id' => 'required|exists:client_requests,id',
            'invoice_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ];
    }
}
