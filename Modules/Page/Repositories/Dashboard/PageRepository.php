<?php

namespace Modules\Page\Repositories\Dashboard;

use Illuminate\Support\Facades\Artisan;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\Page\Entities\Page;
use Spatie\ResponseCache\Facades\ResponseCache;

class PageRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(Page::class);
        $this->statusAttribute = ['status','show_in_header','show_in_footer'];
    }


    public function modelCreated($model, $request, $is_created = true): void
    {
        $this->setHomePage($model, $request);
    }
    public function modelUpdated($model, $request): void
    { 
        $this->setHomePage($model, $request);
    }

    private function setHomePage($model, $request)
    {
        ResponseCache::clear(['api-pages']);
        Artisan::call('cache:clear');

        if($request->header_menu&&in_array('as_home_page',$request->header_menu))
        {
            $oldHomes = $this->getModel()
            ->where('header_menu','LIKE', "%as_home_page%")
            ->where('id', '!=', $model->id)
            ->get();

            foreach($oldHomes as $oldHome){
                $headers = $oldHome->header_menu;

                if (($key = array_search('as_home_page', $headers)) !== false) {
                    unset($headers[$key]);
                }
                
                $oldHome->header_menu = $headers;
                $oldHome->save();
            }
        }
    }

    private function syncFrontSections($model, $request)
    {
        
        $model->frontSections()->sync($request->custom_sections);
    }

    public function findById($id)
    {
        if (method_exists($this->model, 'trashed')) {
            $model = $this->getModel()->with("frontSections")->withDeleted()->findOrFail($id);
        } else {
            $model = $this->getModel()->with("frontSections")->findOrFail($id);
        }

        return $model;
    }
}
