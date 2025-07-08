<?php

namespace Modules\Apps\Components\Livewire\Statistics;

use Modules\Apps\Services\DashboardStatisticsService;

class Requests extends Events
{
    public $totalCount = 0;
    
    public function commitSetProperity()
    {
        $this->totalCount = collect($this->data)->sum('count'); 
    }

    public function rebuildScript()
    {
        $this->dispatch('rebuild-scripts', data: $this->data);
    }

    public function data()
    {
        $statisticsService = new DashboardStatisticsService();

        return $statisticsService->getRequests($this->req);
    }

    public function render()
    {
        return view('apps::dashboard.components.livewire.statistics.requests');
    }

}
