<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Http\Requests\Api\SubmitReportRequest;
use Modules\Catalog\Repositories\Api\ReportRepository;
use Modules\User\Entities\Client;
use Modules\User\Entities\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Catalog\Entities\ClientRequest;

class ReportController extends ApiController
{
    protected $repository;

    public function __construct(ReportRepository $repository)
    {
        $this->repository = $repository;
    }
    
    public function submitReport(SubmitReportRequest $request)
    {
        try {
            switch ($request->report_on) {
                case 'client':
                    $reportable = Client::findOrFail($request->model_id);
                    break;

                case 'admin':
                    $reportable = User::findOrFail($request->model_id);
                    break;

                case 'request':
                    $reportable = ClientRequest::findOrFail($request->model_id);

                    if (!$reportable->checkClientInRequest()) {
                        return $this->error(__('Unauthorized to do this action'));
                    }

                    break;

                default:
                    $reportable = null;
                    break;
            }

            $report = $this->repository->submitReport($request, $reportable);

            if (!$report)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response();
        } catch (ModelNotFoundException $e) {
            return $this->error(__("Model doesn't exists"));
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
