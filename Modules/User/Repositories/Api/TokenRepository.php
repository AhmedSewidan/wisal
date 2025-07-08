<?php

namespace Modules\User\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\User\Entities\Token;

class TokenRepository
{
    protected $token;
    
    function __construct( Token $token )
    {
        $this->token = $token;
    }

    public function create( Request $request )
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $this->token->create([
                'token' => $request->input('token'),
                'client_id' => $client->id,
                'os' => $request->input('os'),
            ]);

            DB::commit();

            return $client;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function createOrUpdate(Request $request)
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $this->token->updateOrCreate([
                'client_id' => $client->id,
                'os' => $request->input('os'),
            ],[
                'token' => $request->input('token'),
            ]);

            DB::commit();

            return $client;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findById($id)
    {
        return $this->token->find($id);
    }

    public function findByToken($token)
    {
        return $this->token->where('token', $token)->first();
    }
}
