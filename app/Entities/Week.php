<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class Week extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'start_date',
        'end_date'
    ];

    protected $dates = [
        'start_date',
        'end_date'
    ];

    public static function thisWeek()
    {
        return Week::latest('id')->take(1)->first();
    }

    public static function getWeekFromDate($date)
    {
        return Week::whereRaw("? BETWEEN start_date AND end_date", [$date])
            ->first();
    }


}