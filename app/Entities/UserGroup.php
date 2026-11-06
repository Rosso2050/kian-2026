<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserGroup extends Model
{
    protected $fillable=['title','user_ids'];

    public function getUsersAttribute()
    {
        return (!is_null($this->user_ids)?json_decode($this->user_ids,true):[]);
    }
}
