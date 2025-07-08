<?php

namespace Modules\Catalog\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Catalog\Entities\Message;

class MessageRepository
{
    protected $message;
    
    function __construct( Message $message )
    {
        $this->message = $message;
    }

    public function create( Request $request )
    {
        DB::beginTransaction();

        try {
            $client = auth()->guard('client')->user() ?? null;

            if ($client && $client->status == 0) {
                throw new \Exception(__('status is pending'));
            }

            $message = $this->message->create([
                'client_id'       => $client ? $client->id : null,
                'message'         => $request['message'],
                'message_status'  => 'in_review',
                'ip_address'  => $request->ip(),
            ]);

            DB::commit();
            return $message;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function publicMessagesQuery(Request $request)
    {
        return $this->message
            ->query()
            ->where('message_status', 'published')
            ->latest();
    }

    public function myMessagesQuery(Request $request)
    {
        $client = auth()->guard('client')->user() ?? null;

        if ($client && $client->status == 0) {
            throw new \Exception(__('status is pending'));
        }

        if($client){
            $query = $client->messages();
        }else{
            $query = $this->message
                ->query()
                ->where('ip_address', $request->ip());
        }

        return $query->latest();
    }

    public function findById($id)
    {
        return $this->message->findOrFail($id);
    }

}
