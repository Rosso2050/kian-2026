<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Vlf.
 *
 * @package namespace App\Entities;
 */
class UserPerm extends Model implements Transformable
{
    use TransformableTrait;
    public $timestamps = false;
    protected $table = "user_perms";
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['UserID','permID','value'];

}
