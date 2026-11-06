<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserRecordedCourse extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'recorded_course_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recordedCourse()
    {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }

    public function contactProofs()
    {
        return $this->hasMany(UserCourseContactProof::class, 'user_recorded_course_id')->orderBy('created_at', 'desc');
    }
}

