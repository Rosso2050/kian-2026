<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class FwNodeBv.
 *
 * @package namespace App\Entities;
 */
class FwNodeBv extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'node_id',
        'bv_left',
        'bv_right',
        'total_bv_left',
        'total_bv_right'
    ];

    public function node()
    {
        return $this->belongsTo(FwUserNode::class, 'node_id', 'id');
    }

}
