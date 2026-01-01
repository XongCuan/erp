<?php

namespace Domains\Dashboard\Http\Controllers\Cms;

use Domains\Core\Http\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('cms.dashboard.index');
    }
}