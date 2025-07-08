<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Modules\Catalog\Entities\Package;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class PackageRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(Package::class);
        $this->statusAttribute = [
            "unlimited_status"
        ];
    }
}
