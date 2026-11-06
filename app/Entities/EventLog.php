<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class EventLog extends Model
{

    public $timestamps = false;

    protected $table = 'event_log';

    protected $dates = ['timestamp'];

}