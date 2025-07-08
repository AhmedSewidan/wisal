<?php

namespace Modules\Transaction\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Catalog\Entities\ClientRequestPayment;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\User\Entities\Subscription;

class TransactionController extends Controller
{
    use CrudDashboardController;
}
