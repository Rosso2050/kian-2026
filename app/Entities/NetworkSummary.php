<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class CoPartnerCycle.
 *
 * @package namespace App\Entities;
 */
class NetworkSummary extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    public function User()
    {
        return $this->belongsTo('App\Entities\User','user_id');
    }
    public function Parent()
    {
        return $this->belongsTo('App\Entities\NetworkSummary','parent_id');
    }
}
