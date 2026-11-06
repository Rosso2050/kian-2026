<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/15/18
 * Time: 12:45 PM
 */

namespace App\Http\Controllers\Backend\Marketing;



class IndexController extends Controller
{
    /*
     * Marketing Reports
     * - Binary Sales
     * - Retail Sales
     * */
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        return view($this->viewPrefix.'index')
            ->with('title', 'Marketing');
    }
}