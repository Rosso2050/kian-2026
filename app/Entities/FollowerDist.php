<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class ProspectDist.
 *
 * @package namespace App\Entities;
 */
class FollowerDist extends Model implements Transformable
{

    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'follower_dists';
    protected $fillable = [
        'follower_id',
        'owner_id',
        'status',
        'new_user_id',
        'is_granted',
        'granted_by',
    ];

    public function Follower()
    {
        return $this->belongsTo('App\Entities\Follower', 'follower_id');
    }

    public function Owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function GrantedBy()
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function DistStatus()
    {
        return $this->belongsTo('App\Entities\FollowerStatus', 'status');
    }
}
