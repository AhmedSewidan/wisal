<?php

namespace Modules\Apps\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use DomPDF;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('apps::dashboard.index');
    }
}
