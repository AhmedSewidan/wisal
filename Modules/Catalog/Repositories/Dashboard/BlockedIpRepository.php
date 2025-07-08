<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Illuminate\Support\Facades\DB;
use Modules\Catalog\Entities\BlockedIp;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class BlockedIpRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(BlockedIp::class);
    }

    public function toggleBlockIp($IPAddress)
    {
        DB::beginTransaction();

        try {
            $model = $this->findByIP($IPAddress);

            if( $model ) {
                $model->delete();
            }else{
                $this->getModel()->create([
                    "user_id" => auth()->user()->id ?? null,
                    "ip_address" => $IPAddress
                ]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findByIP($IPAddress)
    {
        return $this->getModel()->where("ip_address", $IPAddress)->first();
    }
}
