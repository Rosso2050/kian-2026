<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/15/18
 * Time: 1:13 PM
 */

namespace App\Http\Controllers\Backend\Marketing;

use Illuminate\Support\Facades\View;

class Controller extends \App\Http\Controllers\Controller
{
    protected $viewPrefix = 'backend.marketing.';

    public function __construct()
    {
        View::share('menu', $this->makeMenu('marketing.menu.build'));
        View::share('navbarTitle', 'Marketing Board');
    }

    public function breadcrumbs($breadcrumbs = [])
    {
        return [
                [
                    'title' => 'Marketing',
                    'url' => route('be.marketing.index')
                ]
            ] + $breadcrumbs;
    }
}