<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Rank.
 *
 * @package namespace App\Entities;
 */
class Rank extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'conditions',
        'order'
    ];

    protected $casts = [
        'conditions' => 'array'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_ranks');
    }

    public function getNextAttribute()
    {
        return $this->where('order', $this->order + 1)
            ->first();
    }

    public function getPreviousAttribute()
    {
        return $this->where('order', $this->order - 1)
            ->first();
    }


    // Has conditions

}
