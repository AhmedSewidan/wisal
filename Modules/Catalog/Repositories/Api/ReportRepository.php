<?php

namespace Modules\Catalog\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Catalog\Entities\Report;

class ReportRepository
{
    protected $report;
    
    function __construct( Report $report )
    {
        $this->report = $report;
    }

    public function submitReport( Request $request, $reportable = null )
    {
        DB::beginTransaction();

        try {
            $client = request()->user();

            $report = $this->report->create([
                'client_id'       => $client->id,
                'reason'          => $request['reason'],
                'reportable_id' => $reportable ? $reportable->id : null,
                'reportable_type' => $reportable ? get_class( $reportable) : null,
            ]);

            DB::commit();
            return $report;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findById($id)
    {
        return $this->report->findOrFail($id);
    }

}
