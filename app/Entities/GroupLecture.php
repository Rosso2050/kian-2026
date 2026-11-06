<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class GroupLecture extends Model
{
    protected $fillable = [
        'group_id',
        'datetime',
        'meeting_details',
    ];
}
