<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class ExpectedMember.
 *
 * @package namespace App\Entities;
 */
class Follower extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'fullname',
        'country_id',
        'governorate_id',
        'city_id',
        'age',
        'mobile',
        'fb',
        'buyed',
    ];

    public function Owner()
    {
        return $this->hasOneThrough(
            User::class,
            FollowerDist::class,
            'follower_id',
            'id',
            'id',
            'owner_id'
        );
    }
    public function Dist()
    {
        return $this->hasOne(FollowerDist::class, 'follower_id');
    }
    public function Country()
    {
        return $this->belongsTo('App\Entities\Country', 'country_id');
    }
    public function Governorate()
    {
        return $this->belongsTo('App\Entities\State', 'governorate_id');
    }
    public function City()
    {
        return $this->belongsTo('App\Entities\City', 'city_id');
    }
}
