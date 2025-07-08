<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;

class ReportRepository extends CrudRepository
{
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'client:id,name',
            'reportable',
        ])->orderBy('read_at', 'asc');

        return $query;
    }

    public function makeAsRead($id)
    {
        $report = $this->findById($id);
        $report->update(['read_at' => \Carbon\Carbon::now()]);
        return $report;
    }
}
