<?php

namespace Modules\Transaction\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\Transaction\Entities\Transaction;

class TransactionRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(new Transaction());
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
            'transaction',
            'media'
        ]);
        
        if($request->has('model')){
            $query->pendingTransaction($request->input('model'));
        }

        return $query;
    }

    public function acceptVodaInstaTransaction($id)
    {
        try {
            $model = $this->findById($id);

            $model->update(['status' => Transaction::PAID]); 

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function rejectVodaInstaTransaction($id)
    {
        try {
            $model = $this->findById($id);

            $model->update(['status' => Transaction::FAILED]); 

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
