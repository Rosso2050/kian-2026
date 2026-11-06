<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Bonus.
 *
 * @package namespace App\Entities;
 */
class Bonus extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    public function transactions()
    {
        return $this->belongsToMany(
            Transaction::class,
            'user_bonuses',
            'bonus_id',
            'transaction_id'
        );
    }

}
