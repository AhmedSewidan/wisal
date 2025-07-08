<?php

namespace Modules\Page\Http\Controllers\Api;

use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Page\Entities\Page;
use Illuminate\Support\Str;

class PageController extends ApiController
{

    public function homePage()
    {
        $page = Page::where('header_menu', 'LIKE', '%as_home_page%')->active()->first();
        return $this->pageResponse($page);
    }

    public function page($id)
    {
        $page = Page::active()->where(function($query) use($id){
            $query->AnyTranslation('slug',$id);
            $query->orWhere('id',$id);
        })->first();
        
        return $this->pageResponse($page);
    }

    public function pageSections()
    {
        $page = Page::active()->whereNotNull('header_menu')->get(['id','slug','title','header_menu']);
        return $this->response($page);
    }

    public function pageResponse($page)
    {
        if(!$page)
            return $this->error(__("Not found"));

        $content = view('page::api.section-builder', compact('page'))->render();
        $content = str_replace('FRONT_URL',env("APP_FRONTEND"), $content);
        
        return $this->response([
            'version'=> Str::random(10),
            'content'=> $content,
        ]);
    }
}
