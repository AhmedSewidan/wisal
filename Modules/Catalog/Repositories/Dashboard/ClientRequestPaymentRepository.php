<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\Catalog\Entities\ClientRequestPayment;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class ClientRequestPaymentRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(ClientRequestPayment::class);
        $this->statusAttribute = [];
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
        if($request->has('type') && $request->input('type') == 'transaction'){
            $query->with([
                'request',
                'senderClient',
                'receiverClient',
                'transaction',
                'transaction.media',
            ])->pendingTransactions();
        }

        return $query;
    }

    public function failedPayment($id)
    {
        try {
            $model = $this->findById($id);

            $model->update(['status' => 'failed']); 

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function successPayment($id)
    {
        try {
            $model = $this->findById($id);
            
            return $model->successPayment();

            return $model;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
