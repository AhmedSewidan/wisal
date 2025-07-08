<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class ClientRequestRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(ClientRequest::class);
        $this->statusAttribute = [];
    }

    /**
     * Prepare Data before save or edir
     *
     * @param array $data
     * @param \Illuminate\Http\Request $request
     * @param boolean $is_create
     * @param object $model
     * @return array
     */

    public function prepareData(array $data, Request $request, $is_create = true, $model = null): array
    {
        if (!empty($request->meeting_date) && !empty($request->meeting_time)) {
            $data['meeting_date'] = Carbon::parse("{$request->meeting_date} {$request->meeting_time}")->timestamp;
        }

        return $data;
    }


    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'sender:id,name',
            'receiver:id,name',
            'user:id,name'
        ]);

        $statusClass = \Modules\Catalog\Enums\ClientRequestStatus::class;

        $query->when($request->has('req_status'), function ($query) use ($request, $statusClass) {
            $query->when($request->req_status == 'active', function ($query) use ($statusClass) {
                $query->whereIn('status', $statusClass::activeActions);
            })->when($request->req_status == 'rejected', function ($query) use ($statusClass) {
                $query->whereIn('status', $statusClass::rejectedActions);
            })->when($request->req_status == 'completed', function ($query) use ($statusClass) {
                $query->whereIn('status', $statusClass::completedActions);
            });
        });
        

        return $query;
    }
}
