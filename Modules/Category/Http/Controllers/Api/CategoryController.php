<?php

namespace Modules\Category\Http\Controllers\Api;

use Modules\Apps\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use Modules\Category\Http\Requests\Api\AnswerQuestionsRequest;
use Modules\Category\Transformers\Api\CategoryResource;
use Modules\Category\Repositories\Api\CategoryRepository;

class CategoryController extends ApiController
{
    protected $repository;

    public function __construct( CategoryRepository $repository )
    {
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        $categories = $this->repository->getAll($request);

        return $this->response([
            'categories' => CategoryResource::collection($categories)
        ]);
    }

    public function answerQuestions(AnswerQuestionsRequest $request)
    {
        try {
            $createAnswers = $this->repository->answerQuestions($request->validated());
            
            if(!$createAnswers){
                return $this->error(__('apps::dashboard.messages.failed'));
            }
            
            return $this->response([]);

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
