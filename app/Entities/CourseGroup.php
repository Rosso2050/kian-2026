<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class CourseGroup extends Model
{
    protected $fillable=['title','description'];

    public function students()
    {
        return $this->hasMany(UserCourse::class,'group_id');
    }
    public function lectures()
    {
        return $this->hasMany(GroupLecture::class,'group_id');
    }
}
