<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-20
 * Time: 02:34
 */

namespace App\Http\Controllers\Backend\Finance;


class DashboardController extends Controller
{
    public function index()
    {
        return view($this->viewPrefix . 'dashboard')
            ->with('breadcrumbs', $this->breadcrumbs)
            ->with('title', 'Finance Dashboard');
    }
}