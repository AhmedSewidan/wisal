<?php

namespace Modules\Apps\Components\Livewire\Statistics;

use Modules\Apps\Services\DashboardStatisticsService;

class MostSellingCourses extends Events
{
    public function rebuildScript()
    {
        $this->dispatch('rebuild-courses', data: $this->data);
    }

    public function data()
    {
        $statisticsService = new DashboardStatisticsService();

        return $statisticsService->getMostSellingCourses($this->req);
    }

    public function render()
    {
        return view('apps::dashboard.components.livewire.statistics.most-selling-courses');
    }
}
