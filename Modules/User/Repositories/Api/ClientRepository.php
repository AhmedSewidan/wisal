<?php

namespace Modules\User\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\User\Entities\Client;

class ClientRepository
{
    protected $client;
    
    function __construct( Client $client )
    {
        $this->client = $client;
    }

    public function update( Request $request )
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $client->update($request->validated());

            DB::commit();

            return $client;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findById($id)
    {
        return $this->client->findOrFail($id);
    }
}
