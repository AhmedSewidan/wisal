<?php

namespace Modules\Catalog\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Entities\Feedback;
use Modules\User\Entities\Client;
use Modules\User\Repositories\Api\ClientRepository;

class FeedbackRepository
{
    protected $feedback;
    protected $request;
    
    function __construct( Feedback $feedback, ClientRequest $request)
    {
        $this->feedback = $feedback;
        $this->request = $request;
    }

    public function create( Request $request, $feedbackable)
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $record = $this->feedback->create([
                'client_id' => $client->id,
                'client_request_id'  => $request->request_id,
                'feedbackable_id'       => $feedbackable->id,
                'feedbackable_type'     => get_class($feedbackable),
                'note'  => $request->feedback,
            ]);

            DB::commit();
            return $record;
        } catch (\Throwable $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findRequestById($id)
    {
        return $this->request->find($id);
    }

}
