<?php

namespace Modules\Category\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Category\Entities\Category;
use Modules\Category\Entities\CategoryValue;

class AnswerQuestionsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        // Get the data to validate
        $data = $this->json()->all();
        
        if (empty($data)) {
            return [
                'data' => 'required|array|min:1',
            ];
        }

        $rules = [
            '*.category_id' => [
                'required',
                'exists:categories,id',
            ],
            '*.answers' => [
                'required',
                'array',
            ],
        ];
        
        // Add custom validation rule for each item in the array
        foreach ($data as $index => $item) {
            if (isset($item['category_id'])) {
                
                $category = Category::find($item['category_id']);
                
                if ($category && $category->max_num_choices) {
                
                    $rules["$index.answers.*"] = [
                        'required',
                        'integer',
                        Rule::exists('category_values', 'id')->where('category_id', $category->id),
                    ];
                    
                    $rules["$index.answers"] = [
                        'required',
                        'array',
                        'max:' . $category->max_num_choices
                    ];
                }
            }
        }
        
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            '*.category_id.required' => __('Category Required'),
            '*.category_id.exists' => __('Category Not Found'),
            '*.answers.required' => __('Answers Required'),
            '*.answers.array' => __('Answers Must Be Array'),
            '*.answers.max' => __('Answers Max Limit') . ' :max ' . __('Answers')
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