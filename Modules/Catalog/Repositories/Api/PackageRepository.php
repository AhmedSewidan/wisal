<?php

namespace Modules\Catalog\Repositories\Api;

use Modules\Catalog\Entities\Package;

class PackageRepository
{
    protected $package;

    function __construct(Package $package)
    {
        $this->package = $package;
    }

    public function query()
    {
        return $this->package
            ->where('price', '>', 0);
    }
}
