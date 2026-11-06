<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    const CREATED_AT = 'timestamp';

    protected $table = "delivery_status";

    public $timestamps = false;

    protected $dates = ['timestamp'];

    protected $fillable = ['status', 'notes', 'timestamp'];

    public function order()
    {
        return $this->belongsTo('App\Entities\Order');
    }


}