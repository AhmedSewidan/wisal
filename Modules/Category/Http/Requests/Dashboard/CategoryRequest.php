<?php

namespace Modules\Category\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
                    'question.*' => 'required|string|max:255',
                    'max_num_choices' => 'required|integer',
                    'max_num_choices_in_filter' => 'required|integer',
                ];

                //handle updates
            case 'put':
            case 'PUT':
                return [
                    'title.*' => 'required|string|max:255',
                    'question.*' => 'required|string|max:255',
                    'max_num_choices' => 'required|integer',
                    'max_num_choices_in_filter' => 'required|integer',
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
