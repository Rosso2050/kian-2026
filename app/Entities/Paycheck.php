<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class Paycheck extends Model
{
    public $timestamps = false;

    protected $table = "paychecks";

    protected $fillable = [
        'checkId',
        'transId',
        'toId',
        'type'
    ];

}