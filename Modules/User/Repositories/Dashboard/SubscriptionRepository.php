<?php

namespace Modules\User\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\User\Entities\Subscription;

class SubscriptionRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(new Subscription());
    }
    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'client:id,name',
        ]);

        if($request->has('type') && $request->input('type') == 'transaction'){
            $query->with([
                'package',
                'transaction',
                'transaction.media',
            ])->pendingTransactions();
        }else{
            $query->where('status', 'active')->orderByDesc('created_at');
        }

        return $query;
    }

    public function packagesQueryTable($request)
    {
        $query = $this->getModel()
            ->where('package_id', $request['package_id'])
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

    public function cancelSubscription($id)
    {
        try {
            $model = $this->findById($id);

            $model->update(['status' => 'canceled']); 

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function activeSubscription($id)
    {
        try {
            $model = $this->findById($id);
            
            $model->update(['status' => 'active']); 

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}