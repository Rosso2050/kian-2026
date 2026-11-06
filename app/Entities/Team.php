<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable=[
        'title',
        'status',
    ];
}
