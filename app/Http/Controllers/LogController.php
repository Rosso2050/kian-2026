<?php

namespace App\Http\Controllers;


use App\Entities\EventLog;

class LogController extends Controller
{
    public function __construct()
    {

    }

    public function index()
    {
        $types = [
            991, 992
        ];

        $log = EventLog::whereIn('event_id', $types)
            ->orderBy('timestamp', 'DESC')
            ->paginate();

        return view('backend.log.index')
            ->with('title', 'Log')
            ->with('log', $log)
            ->with('menu', $this->adminMenu());

    }

}