<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Area.
 *
 * @package namespace App\Entities;
 */
class Deposit extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'cashAmount',
        'trans_person',
        'bank_id',
        'trans_datetime',
        'attach',
        'status',
        'refuse_reason',
    ];

    public function Bank()
    {
        return $this->belongsTo('App\Entities\Bank', 'bank_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Entities\User', 'user_id');
    }

}
