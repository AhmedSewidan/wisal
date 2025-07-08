<?php

namespace Modules\User\Repositories\Dashboard;

use Illuminate\Http\Request;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\User\Entities\Profile;

class ProfileRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(Profile::class);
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
    public function prepareData(array $data, Request $request, $is_create = true,$model = null): array
    {
        $data['year_of_birth'] = $this->model::calculateYearOfBirth($request->age);
        return $data;
    }
}
