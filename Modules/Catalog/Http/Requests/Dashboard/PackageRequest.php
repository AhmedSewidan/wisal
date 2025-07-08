<?php

namespace Modules\Catalog\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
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
                    'title.*' => 'required|string|max:255',
                    'description.*' => 'nullable|string',
                    'price' => 'required|numeric|min:0',
                    'price_out_egypt' => 'required|numeric|min:0',
                    'likes_number' => 'nullable|integer|min:0',
                    'period_in_days' => 'required|integer|min:1',
                ];
                //handle updates
            case 'put':
            case 'PUT':
                return [
                    'title.*' => 'required|string|max:255',
                    'description.*' => 'nullable|string',
                    'price' => 'required|numeric|min:0',
                    'price_out_egypt' => 'required|numeric|min:0',
                    'price_egp' => 'required|numeric|min:0',
                    'likes_number' => 'nullable|integer|min:0',
                    'period_in_days' => 'required|integer|min:1',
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
