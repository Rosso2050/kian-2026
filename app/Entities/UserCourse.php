<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Area.
 *
 * @package namespace App\Entities;
 */
class UserCourse extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'order_id',
        'course_id',
        'fullname',
        'status',
        'group_id',
        'created_by',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class,'order_id');
    }
    public function course()
    {
        return $this->belongsTo(Course::class,'course_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function group()
    {
        return $this->belongsTo(CourseGroup::class,'group_id');
    }

    public function contactProofs()
    {
        return $this->hasMany(UserCourseContactProof::class, 'user_course_id')->orderBy('created_at', 'desc');
    }



}
