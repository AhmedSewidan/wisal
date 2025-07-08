<?php

namespace Modules\Category\Repositories\Dashboard;

use Modules\Category\Entities\Category;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class CategoryRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(Category::class);
        $this->statusAttribute = [
            "show_in_register",
            "show_in_filter"
        ];
    }
}
