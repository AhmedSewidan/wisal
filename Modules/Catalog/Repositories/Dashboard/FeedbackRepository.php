<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;

class FeedbackRepository extends CrudRepository
{
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'client:id,name',
            'feedbackable:id,name',
        ]);
        
        return $query->orderByDesc('created_at');
    }

    public function requestsQueryTable($request)
    {
        $query = $this->getModel()
            ->where('client_request_id', $request['client_request_id'])
            ->where(function ($query) use ($request) {

                if($request->input('search')){

                    $query->where('id', 'like', '%' . $request->input('search') . '%');
                    $this->appendSearch($query, $request);
                    foreach ($this->getModelTranslatable() as $key) {
                        $query->orWhere($key . '->' . locale(), 'like', '%' . $request->input('search') . '%');
                    }
                }
            });

        $query = $this->filterDataTable($query, $request);
        return $query;
    }

}
