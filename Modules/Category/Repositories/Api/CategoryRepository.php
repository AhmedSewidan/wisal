<?php

namespace Modules\Category\Repositories\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Category\Entities\Category;
use Modules\Category\Entities\CategoryValueClient;

class CategoryRepository
{
    protected $category;
    
    function __construct( Category $category )
    {
        $this->category = $category;
    }

    public function findById($id)
    {
        return $this->category->findOrFail($id);
    }

    public function getAll(Request $request)
    {
        return $this->category
            ->with(['categoryValues'])
            ->when( $request->has('type'), function ($query) use ($request){
                return $query->when($request->type === 'register', function ($query){
                    return $query->where('show_in_register', 1);
                })
                ->when($request->type === 'filter', function ($query){
                    return $query->where('show_in_filter', 1);
                });
            })
            ->get();
    }

    public function answerQuestions($questions)
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            foreach($questions as $question){
                $category = $this->findById($question['category_id']);
    
                $categoryValues = $category->categoryValues()->pluck('id');
    
                CategoryValueClient::where('client_id', $client->id)
                                ->whereIn('category_value_id', $categoryValues)
                                ->delete();
                
                $answers = array_unique( array_values($question['answers']) ); 

                $client->categoryValues()->attach($answers);
    
            }

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

}
