<?php

namespace Modules\Catalog\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Catalog\Entities\Ignore;

class IgnoreRepository
{
    protected $ignore;
    
    function __construct( Ignore $ignore )
    {
        $this->ignore = $ignore;
    }

    public function create( Request $request )
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $oldIgnore = $this->findByIgnoredIdOrIgnorer($request->ignored_id);

            if ($oldIgnore) {
                throw new \Exception(__('This client is already ignored'));
            }

            $record = $this->ignore->create([
                'ignorer_id'       => $client->id,
                'ignored_id'       => $request['ignored_id']
            ]);

            $submitLikeResult = $client->submitLike();
            if (!$submitLikeResult['status']) {
                return $submitLikeResult;
            }

            DB::commit();
            return ['status' => true];
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function mostIgnoreClient( Request $request )
    {
        DB::beginTransaction();

        try {
            $oldIgnore = $this->findByIgnoredId($request->ignored_id);

            if (!$oldIgnore) {
                throw new \Exception(__("You did not ignore this client before"));
            }

            $oldIgnore->update([
                'can_show' => false,
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findByIgnoredId($id)
    {
        $client = request()->user();
        return $this->ignore
            ->where(function($query) use ($client, $id) {
                $query->where('ignorer_id', $client->id)
                    ->where('ignored_id', $id);
            })
            ->first();
    }

    public function findByIgnoredIdOrIgnorer($id)
    {
        $client = request()->user();
        return $this->ignore
            ->where(function($query) use ($client, $id) {
                $query->where('ignorer_id', $client->id)
                    ->where('ignored_id', $id);
            })
            ->orWhere(function($query) use ($client, $id) {
                $query->where('ignorer_id', $id)
                    ->where('ignored_id', $client->id);
            })
            ->first();
    }

    public function checkAndCompletelyIgnore($id)
    {
        $oldIgnore = $this->findByIgnoredId($id);

        if($oldIgnore) {
            $oldIgnore->delete();
        }

        return true;
    }

}
