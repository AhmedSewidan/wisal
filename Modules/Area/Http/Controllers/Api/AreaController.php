<?php

namespace Modules\Area\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Area\Transformers\Api\CityResource;
use Modules\Area\Transformers\Api\CountryResource;
use Modules\Area\Transformers\Api\StateResource;
use Modules\Area\Repositories\WebService\AreaRepository as Area;

class AreaController extends ApiController
{
    protected $area;

    function __construct(Area $area)
    {
        $this->area = $area;
    }

    public function countries(Request $request)
    {
        $countries = $this->area->getAllCountries();
        $result = $countries ? CountryResource::collection($countries) : [];
        return $this->response($result);
    }

    public function getCountriesWithCitiesAndStates(Request $request)
    {
        $countries = $this->area->getCountriesWithCitiesAndStates($request);
        $result = $countries ? CountryResource::collection($countries) : [];
        return $this->response($result);
    }

    public function cities(Request $request, $id)
    {
        $cities = $this->area->getAllCitiesByCountryId($id);
        $result = $cities ? CityResource::collection($cities) : [];
        return $this->response($result);
    }

    public function states(Request $request, $id)
    {
        $states = $this->area->getAllStatesByCityCountryId($id, $request->flag);
        $result = $states ? StateResource::collection($states) : [];
        return $this->response($result);
    }
}
