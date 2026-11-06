<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 2:27 AM
 */
class UserDep extends Model
{

    protected $table = 'users_dep';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_id',
        'ref_id',
        'password',
        'pin',
        'attempts'
    ];

    public function user()
    {
        return $this->belongsTo('App\Entities\User');
    }

}