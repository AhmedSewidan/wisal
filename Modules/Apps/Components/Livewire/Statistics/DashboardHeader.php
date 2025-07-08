<?php

namespace Modules\Apps\Components\Livewire\Statistics;

use Modules\Apps\Services\DashboardStatisticsService;

class DashboardHeader extends Events
{
    public function data()
    {
        $statisticsService = new DashboardStatisticsService();

        return $statisticsService->getGeneralStats($this->req);
    }

    public function render()
    {
        return view('apps::dashboard.components.livewire.statistics.dashboard-header');
    }

}
