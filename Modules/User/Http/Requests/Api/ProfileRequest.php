<?php

namespace Modules\User\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Category\Entities\Category;
use Modules\Category\Http\Requests\Api\AnswerQuestionsRequest;
 
class ProfileRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name'       => 'sometimes|string|max:70',
            'length'     => 'nullable|min:0',
            'state_id'   => 'sometimes|exists:states,id',
            'bio'        => 'nullable|string',
        ];

        $questions = $this->input('questions', []);

        // Add custom validation rule for each item in the array
        foreach ($questions as $index => $item) {
            if (isset($item['category_id'])) {
                
                $category = Category::find($item['category_id']);
                
                if ($category && $category->max_num_choices) {
                
                    $rules["questions.$index.answers.*"] = [
                        'required',
                        'integer',
                        Rule::exists('category_values', 'id')->where('category_id', $category->id),
                    ];
                    
                    $rules["questions.$index.answers"] = [
                        'required',
                        'array',
                        'max:' . $category->max_num_choices
                    ];
                }
            }else{
                $rules["questions.$index.category_id"] = [
                    'required',
                    'integer',
                    Rule::exists('categories', 'id'),
                ];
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
            'questions.*.category_id.required' => __('Category Required'),
            'questions.*.category_id.exists' => __('Category Not Found'),
            'questions.*.answers.required' => __('Answers Required'),
            'questions.*.answers.array' => __('Answers Must Be Array'),
            'questions.*.answers.max' => __('Answers Max Limit') . ' :max ' . __('Answers')
        ];
    }
}
