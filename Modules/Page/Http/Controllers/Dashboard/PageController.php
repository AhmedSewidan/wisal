<?php

namespace Modules\Page\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Modules\Apps\Entities\CustomSection;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Spatie\ResponseCache\Facades\ResponseCache;

class PageController extends Controller
{
    use CrudDashboardController;


    public function manageContent($id)
    {
        $withheaderandfooter = true;
        $model = $this->repository->findById($id);

        return $this->view('manage-content',compact('model','withheaderandfooter'));
    }

    public function addSectionView($id)
    {
        $model = $this->repository->findById($id);
        return $this->view('choce-section',compact('model'));
    }

    public function addSection($id, $sectionId)
    {
        ResponseCache::clear(['api-pages']);
        Artisan::call('cache:clear');

        $model = $this->repository->findById($id);
        $section = CustomSection::create([
            'status' => 1,
            'order' => $model->frontSections()->count() + 1,
            'type' => $sectionId,
        ]);

        $section->value()->create([
            'order' => 1,
        ]);

        $model->frontSections()->attach([$section->id]);

        return $this->createdResponse([] , [
            true , 
            __('apps::dashboard.messages.created'),
            'url' => route("dashboard.pages.manage.content",$model->id)
        ]);
    }

    public function addChildSection($id, $parentId)
    {
        ResponseCache::clear(['api-pages']);
        Artisan::call('cache:clear');

        $model = $this->repository->findById($id);
        $parent = $model->frontSections()->findOrFail($parentId);
        $section = CustomSection::create([
            'status' => 1,
            'order' => $model->frontSections()->count() + 1,
            'type' => "child_{$parent->type}",
            'parent_id' => $parent->id,
        ]);

        $section->value()->create([
            'order' => 1,
        ]);

        return $this->createdResponse([] , [
            true , 
            __('apps::dashboard.messages.created'),
            'url' => route("dashboard.pages.manage.content",$model->id)
        ]);
    }
}
